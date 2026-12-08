<?php

namespace App\Services;

use App\Models\Collage\Student;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class UserService
{
    public function store(array $data): User
    {
        return User::create($data);
    }

    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Student::query()->paginate($perPage);
    }

    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }
}
