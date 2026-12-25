# PHP messaging app

A small two-person chat in plain PHP and MySQL, without a framework. It stores messages, keeps them in order and fetches only the new ones.

## How it works

1. `check_user.php` finds a user by name and opens the session.
2. `send_message.php` stores a message with the next sequence number.
3. The page asks `get_new_messages.php` for everything after the last number it has seen.

## Run it

1. Create a MySQL database and import the two files in `Message App/`, users first.
2. Set `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` in the environment. Without them it tries `root` on `localhost`, database `messages`.
3. Serve the folder with PHP: `php -S localhost:8000`

This is a learning project: it has no passwords and no access control, so it isn't meant to be deployed.

## Stack

PHP, MySQL, JavaScript
