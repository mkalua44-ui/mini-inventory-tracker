# Mini Inventory Tracker

A small Laravel application for managing an inventory of items. It supports creating, viewing, editing, and deleting items, searching by name, filtering by stock status, and adjusting item quantities.

## Requirements

- PHP 8.3 or later, with the SQLite extension enabled
- Composer
- Node.js and npm

## Set up locally

1. Extract the project ZIP and open a terminal in the project directory.
2. Make sure the SQLite database file exists. If it does not, create an empty one:

   ```bash
   touch database/database.sqlite
   ```

3. Install the project dependencies and prepare the app:

   ```bash
   composer setup
   ```

   This installs PHP and JavaScript dependencies, creates `.env` from `.env.example` if needed, generates the application key, runs database migrations, and builds the frontend assets.

4. Start the local Laravel server:

   ```bash
   php artisan serve
   ```

5. Open the local URL printed by Artisan (typically `http://127.0.0.1:8000`).

The app uses a local SQLite database. Add items from the inventory page to get started.

### Frontend development

To rebuild frontend assets after changes:

```bash
npm run build
```

For Vite's development server and hot reloading, run this in a second terminal:

```bash
npm run dev
```

### Tests

Run the test suite with:

```bash
php artisan test
```

## Implemented functionality

- Create, view, edit, and delete inventory items
- Search items by name
- Filter items by stock status
- Increase or decrease an item's quantity from the inventory list
- Display stock status based on quantity: **Out of Stock** at 0, **Low Stock** from 1 to 5, and **In Stock** above 5

## Scope and trade-offs

This submission focuses on the core inventory workflow. Releasing stock and exporting reports to PDF or Excel are not implemented; I left them out because of the available time. I preferred not to add these without first understanding the requirements and being able to implement and verify them properly.

## Known issue

During development, I encountered a navigation issue: after starting the server, the app appeared to work, but clicking a button intended to open another page left the app on the current page. I spent most of the allocated time investigating the problem, but was unable to identify its root cause before the deadline. This issue remains unresolved.

## AI assistance

I used ChatGPT and GitHub Copilot to help plan, write, and debug the implemented features. I worked through their assistance to understand the code and its behavior rather than treating generated code as a substitute for that understanding. I also used GitHub Copilot to generate this README.
