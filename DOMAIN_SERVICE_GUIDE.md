# Kapan Membuat Domain Service

Skeleton ini **sengaja tidak** membuatkan `{Entity}DomainService` untuk
setiap entity. Alasannya: forwarding class seperti berikut bukan domain
logic, hanya indirection kosong antara Application dan Repository.

```php
class ChartOfAccountDomainService
{
    public function create(array $data): ChartOfAccount
    {
        return $this->repository->create($data);
    }
    // update(), delete() — sama saja, cuma forwarding
}
```

Command (`Application/{Module}/{Entity}/Commands/*`) di skeleton ini sudah
memanggil `{Entity}RepositoryInterface` secara langsung. Itu sudah benar
dan cukup selama tidak ada business rule yang perlu dijaga.

## Kapan domain service BENAR-BENAR dibutuhkan

Buat domain service manual ketika logic yang akan ditulis:

1. Merupakan business rule/invariant yang nyata (bukan validasi input).
2. Tidak secara alami menjadi milik satu Entity atau Value Object saja.
3. Biasanya melibatkan beberapa domain concept sekaligus.

Contoh nyata (bukan skeleton, tapi ilustrasi):

- `TaxCalculationService` — menghitung pajak lintas beberapa `TaxRate`
  dan `Invoice`, bukan tanggung jawab satu entity.
- `CreditLimitService` — mengecek apakah `SalesOrder` baru akan melebihi
  credit limit `Customer`; melibatkan dua aggregate berbeda.
- `ClosingPeriodPolicy` — menolak jurnal baru jika `FiscalYear` sudah
  ditutup; ini domain invariant lintas beberapa entity Accounting.

## Cara menamainya

Beri nama service berdasarkan **rule/behavior**, bukan berdasarkan nama
entity CRUD-nya:

```text
BENAR:  TaxCalculationService, CreditLimitService, ClosingPeriodPolicy
SALAH:  ChartOfAccountDomainService, CustomerDomainService
```

Jika nama service Anda berakhiran "DomainService" dan isinya cuma
create/update/delete/find/paginate — itu tandanya class tersebut tidak
diperlukan. Hapus, dan biarkan Command memanggil Repository langsung.

## Di mana meletakkannya

```text
app/Domain/{Module}/Services/{RuleName}.php
```

Dipanggil dari dalam Command (Application layer) sebelum atau sesudah
memanggil repository, tergantung kapan invariant tersebut perlu dicek.

## Contoh nyata di skeleton ini

Ada **satu** file contoh domain service yang benar-benar digenerate:

```text
app/Domain/Accounting/Services/AccountDeletionPolicy.php
tests/Unit/Domain/Accounting/Services/AccountDeletionPolicyTest.php
```

Ini mengilustrasikan rule "Account cannot be deleted if it has journal
entries" (contoh dari brief arsitektur awal). File ini **tidak** dipanggil
dari `DeleteChartOfAccountCommand` mana pun — lihat docblock di dalam
file tersebut untuk penjelasan kenapa, dan contoh cara wiring-nya kalau
rule ini nanti dikonfirmasi jadi rule sungguhan.

