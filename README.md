# Basket

Basket is an item, an aisle, a quantity, and whether it is already in the cart.

![List of Grocery List records in Basket](docs/screenshots/list.svg)

![New Groceries form in Basket](docs/screenshots/form.svg)

![Pocket view of Basket](docs/screenshots/pocket.svg)

Basket is the Grocery List for a person in Busan. The only working list in the admin is **Groceries**. Records live in `grocery_items`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Basket when they need item written down before the day moves on. Basket is an item, an aisle, a quantity, and whether it is already in the cart. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Groceries, and add a row. Each row is one grocery list entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Basket screens, not a shared mock. The list shows saved rows. The form shows a new groceries entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Item, Aisle, Quantity, In the cart.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Item | `item` | string | free value |
| Aisle | `aisle` | string | free value |
| Quantity | `qty` | string | free value |
| In the cart | `in_cart` | bool | free value |

- **Item** (`item`) is the string a person fills when they are working in Basket. On the Groceries screen it is not optional decoration. Example: Item 1.
- **Aisle** (`aisle`) is the string a person fills when they are working in Basket. On the Groceries screen it is not optional decoration. Example: Aisle 1.
- **Quantity** (`qty`) is the string a person fills when they are working in Basket. On the Groceries screen it is not optional decoration. Example: Quantity 1.
- **In the cart** (`in_cart`) is the bool a person fills when they are working in Basket. On the Groceries screen it is not optional decoration. Example: yes.

## A worked week

| Item | Aisle | Quantity | In the cart |
| --- | --- | --- | --- |
| Item 1 | Aisle 1 | Quantity 1 | yes |
| Item 2 | Aisle 2 | Quantity 2 | no |
| Item 3 | Aisle 3 | Quantity 3 | yes |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many groceries rows exist.
3. Open **Groceries**.
4. Create a row. Start with **Item**.
5. Fill Aisle, Quantity, In the cart.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Basket does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on grocery list.

## Road ahead

- Export the `grocery_items` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Aisle** falls due.
- Let two people share one Basket login without overwriting each other's last edit.
- Add a quiet weekly email that lists open groceries rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

