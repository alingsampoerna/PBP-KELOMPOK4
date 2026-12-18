<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'nim', 'email', 'password', 'role', 'is_active'];

    // Password selalu di-hash otomatis sebelum disimpan.
    // Penting: jangan pernah mengirim password yang SUDAH di-hash ke insert()/update().
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }

    public function cariByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Apakah email sudah dipakai akun lain (dikecualikan ID tertentu).
     */
    public function emailSudahAda(string $email, ?int $kecualiId = null): bool
    {
        $builder = $this->db->table('users')->where('email', $email);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Aktifkan atau nonaktifkan akun.
     */
    public function setAktif(int $id, bool $aktif): void
    {
        $this->db->table('users')
            ->where('id', $id)
            ->update([
                'is_active'  => $aktif ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }
}
