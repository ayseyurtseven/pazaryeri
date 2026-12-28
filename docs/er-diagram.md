
# Pazaryeri E-Ticaret Sistemi - ER Diyagramı

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : has
    USERS ||--o| SELLERS : owns
    USERS ||--o| CARTS : has
    USERS ||--o{ ORDERS : places
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ FAVORITES : saves

    CATEGORIES ||--o{ CATEGORIES : parent
    CATEGORIES ||--o{ PRODUCTS : contains
    BRANDS ||--o{ PRODUCTS : brands
    SELLERS ||--o{ PRODUCTS : lists
    PRODUCTS ||--o{ PRODUCT_VARIANTS : has

    CARTS ||--o{ CART_ITEMS : contains
    PRODUCTS ||--o{ CART_ITEMS : added
    PRODUCT_VARIANTS ||--o{ CART_ITEMS : selected

    COUPONS ||--o{ ORDERS : applied
    ORDERS ||--o{ SUB_ORDERS : contains
    SELLERS ||--o{ SUB_ORDERS : receives
    SUB_ORDERS ||--o{ ORDER_ITEMS : contains
    PRODUCT_VARIANTS ||--o{ ORDER_ITEMS : purchased
    ORDERS ||--o{ PAYMENTS : has
    ORDER_ITEMS ||--o| RETURNS : has

    PRODUCTS ||--o{ REVIEWS : receives
    PRODUCTS ||--o{ FAVORITES : saved
    SELLERS ||--o{ SELLER_PAYOUTS : receives

    USERS {
        bigint id PK
        string name
        string email
        string phone
        string password
        string role
    }

    ADDRESSES {
        bigint id PK
        bigint user_id FK
        string title
        string city
        string district
        text full_address
        boolean is_default
    }

    SELLERS {
        bigint id PK
        bigint user_id FK
        string store_name
        string slug
        string status
        string tax_number
        string iban
        decimal commission_rate
        string rejection_reason
    }

    CATEGORIES {
        bigint id PK
        bigint parent_id FK
        string name
        string slug
        decimal commission_rate
        int sort
    }

    BRANDS {
        bigint id PK
        string name
        string slug
        string logo
    }

    PRODUCTS {
        bigint id PK
        bigint seller_id FK
        bigint category_id FK
        bigint brand_id FK
        string name
        string slug
        text description
        string status
        boolean is_active
        timestamp deleted_at
    }

    PRODUCT_VARIANTS {
        bigint id PK
        bigint product_id FK
        string sku
        string color
        string size
        decimal price
        decimal discount_price
        int stock
        timestamp deleted_at
    }

    MEDIA {
        bigint id PK
        string model_type
        bigint model_id
        string collection_name
        string file_name
    }

    CARTS {
        bigint id PK
        bigint user_id FK
        string session_id
    }

    CART_ITEMS {
        bigint id PK
        bigint cart_id FK
        bigint product_id FK
        bigint product_variant_id FK
        int quantity
        decimal price
    }

    COUPONS {
        bigint id PK
        string code
        string type
        decimal value
        decimal min_total
        timestamp starts_at
        timestamp ends_at
        int usage_limit
        int used_count
        boolean is_active
    }

    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number
        json address
        decimal subtotal
        decimal discount
        decimal shipping
        decimal total
        string payment_status
        string checkout_token
        bigint coupon_id FK
        string coupon_code
        decimal refunded_total
    }

    SUB_ORDERS {
        bigint id PK
        bigint order_id FK
        bigint seller_id FK
        string status
        string cargo_company
        string tracking_number
        decimal commission_amount
        decimal subtotal
        decimal discount
        decimal shipping
        timestamp delivered_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint sub_order_id FK
        bigint variant_id FK
        string product_name
        decimal price
        int quantity
        decimal commission_amount
    }

    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string provider
        string transaction_id
        decimal amount
        string status
        json raw_response
    }

    RETURNS {
        bigint id PK
        bigint order_item_id FK
        text reason
        string status
        decimal refund_amount
        string seller_note
        timestamp resolved_at
    }

    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        bigint order_item_id FK
        int rating
        text comment
        boolean is_approved
    }

    SELLER_PAYOUTS {
        bigint id PK
        bigint seller_id FK
        string period
        decimal gross
        decimal commission
        decimal net
        timestamp paid_at
    }

    BANNERS {
        bigint id PK
        string title
        string image
        string url
        int sort
        boolean is_active
    }

    FAVORITES {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
    }
```
