# Entity Relationship Diagram (ERD) — Source of Truth

```mermaid
erDiagram
    User ||--o{ DailyTransaction : "records"
    User ||--o{ DailySettlement : "performs"
    Product ||--o{ DailyTransaction : "belongs to"
    Product ||--o{ QuotaHistory : "belongs to"

    User {
        bigint id PK
        string name
        string email
        enum role "pedagang, produsen"
        timestamp created_at
    }

    Product {
        bigint id PK
        string name
        string category
        enum status "active, inactive"
        date evaluation_start_date
        timestamp created_at
    }

    DailyTransaction {
        bigint id PK
        bigint product_id FK
        bigint user_id FK
        date date
        int deposited_qty "titipan"
        int sold_qty "laku"
        int remaining_qty "sisa (auto-calculated)"
    }

    QuotaHistory {
        bigint id PK
        bigint product_id FK
        date date
        int allocated_quota
    }

    DailySettlement {
        bigint id PK
        bigint user_id FK
        date date
        decimal total_amount
        decimal receivable_balance "cumulative piutang"
        timestamp created_at
    }