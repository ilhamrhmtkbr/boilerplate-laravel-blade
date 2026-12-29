<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ChartOfAccount\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel chart_of_accounts. Tambahkan cast dan relasi di sini. */
class ChartOfAccountModel extends Model
{
    use SoftDeletes;

    protected $table = 'chart_of_accounts';

    /** @var list<string> */
    protected $fillable = ['name'];
}
