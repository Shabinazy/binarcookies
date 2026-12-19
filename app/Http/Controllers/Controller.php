<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    protected function hapusJikaTidakDipakai(Model $model, string $pesan): void
    {
        try {
            $model->delete();
        } catch (QueryException $error) {
            $kode = (int) ($error->errorInfo[1] ?? 0);
            $terkait = $kode === 1451 || ($kode === 19
                && str_contains($error->getMessage(), 'FOREIGN KEY constraint failed'));

            if (! $terkait) {
                throw $error;
            }

            throw ValidationException::withMessages(['hapus' => $pesan]);
        }
    }
}
