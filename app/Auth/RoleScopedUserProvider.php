<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class RoleScopedUserProvider extends EloquentUserProvider
{
    public function __construct($hasher, string $model, protected ?string $role = null)
    {
        parent::__construct($hasher, $model);
    }

    public function retrieveById($identifier): ?Authenticatable
    {
        $model = $this->createModel();

        $query = $model->newQuery()->where($model->getAuthIdentifierName(), $identifier);

        if ($this->role) {
            $query->where('role', $this->role);
        }

        return $query->first();
    }

    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        $credentials = array_filter(
            $credentials,
            fn ($key) => ! str_contains($key, 'password'),
            ARRAY_FILTER_USE_KEY
        );

        $model = $this->createModel();
        $query = $model->newQuery();

        if ($this->role) {
            $query->where('role', $this->role);
        }

        foreach ($credentials as $key => $value) {
            if (is_array($value)) {
                continue;
            }

            $query->where($key, $value);
        }

        return $query->first();
    }
}
