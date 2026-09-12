<?php

declare(strict_types=1);

namespace App\Domain\_Examples;

/**
 * ExampleDomainService — CONTOH REFERENSI, BUKAN business logic project ini.
 *
 * File ini sengaja digenerate SEKALI (bukan per-entity/per-module) sebagai
 * pengingat KAPAN Domain Service benar-benar dibutuhkan:
 *
 *   Domain Service dipakai HANYA kalau business logic:
 *   1. benar-benar merupakan domain rule
 *   2. tidak natural dimiliki oleh satu Entity/Value Object saja
 *   3. melibatkan lebih dari satu domain concept/aggregate sekaligus
 *
 * JANGAN membuat "{Entity}DomainService" otomatis untuk tiap entity CRUD —
 * itu balik lagi ke Service+Repository Pattern yang justru ingin kita
 * hindari (lihat ChartOfAccountDomainService lama sebagai contoh salah).
 *
 * Contoh di bawah ini murni ILUSTRASI: "transfer saldo antar akun" —
 * skenario generik/fiktif, BUKAN entity nyata di skeleton ini — supaya
 * polanya bisa dicontek tanpa mengarang business rule punya Anda sendiri.
 *
 * Kalau tidak relevan, hapus folder App\Domain\_Examples ini kapan saja.
 * Kalau relevan, jadikan referensi saat menulis Domain Service pertama
 * Anda yang sungguhan (di namespace App\Domain\{Module}\Services).
 */
final class ExampleDomainService
{
    public function __construct(
        private readonly ExampleAccountRepositoryInterface $accounts,
    ) {}

    /**
     * Transfer melibatkan DUA aggregate (source & destination) sekaligus,
     * dengan invariant ("saldo tidak boleh minus") yang bukan milik satu
     * entity saja — inilah kriteria yang membenarkan Domain Service.
     * Bandingkan dengan Create/Update/DeleteCommand di skeleton ini yang
     * cukup satu repository & tanpa lintas-aggregate rule → TIDAK butuh
     * Domain Service, cukup Command yang langsung panggil Repository.
     */
    public function transfer(int $fromAccountId, int $toAccountId, int $amountInCents): void
    {
        $source      = $this->accounts->findOrFail($fromAccountId);
        $destination = $this->accounts->findOrFail($toAccountId);

        if ($source->balanceInCents() < $amountInCents) {
            throw new InsufficientBalanceException($fromAccountId);
        }

        $this->accounts->save($source->withdraw($amountInCents));
        $this->accounts->save($destination->deposit($amountInCents));
    }
}

/**
 * Interface & class di bawah ini JUGA CONTOH — hanya supaya file ini bisa
 * berdiri sendiri (self-contained) sebagai referensi baca-baca, TIDAK
 * di-bind di ServiceProvider mana pun dan TIDAK dipakai controller mana pun.
 * Kalau Anda benar-benar butuh Domain Service, buat interface & entity-nya
 * sendiri sesuai aggregate asli Anda.
 */
interface ExampleAccountRepositoryInterface
{
    public function findOrFail(int $id): ExampleAccount;
    public function save(ExampleAccount $account): void;
}

final class ExampleAccount
{
    public function __construct(
        public readonly int $id,
        private readonly int $balanceInCents,
    ) {}

    public function balanceInCents(): int
    {
        return $this->balanceInCents;
    }

    public function withdraw(int $amountInCents): self
    {
        return new self($this->id, $this->balanceInCents - $amountInCents);
    }

    public function deposit(int $amountInCents): self
    {
        return new self($this->id, $this->balanceInCents + $amountInCents);
    }
}

final class InsufficientBalanceException extends \DomainException
{
    public function __construct(int $accountId)
    {
        parent::__construct("Account {$accountId} has insufficient balance for this transfer.");
    }
}
