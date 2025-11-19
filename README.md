## Cinema Ticket Checkout

## How to install

- Clone the repository with `git clone`
- Copy the `.env.example` file to `.env` and edit database and mail credentials there
- Run `composer install`
- Run `php artisan key:generate`
- Run `php artisan storage:link`
- Run `php artisan migrate --seed` (it has some seeded data for your testing)
- Run `npm install` and `npm run dev`
- Launch the main URL `/`.

## What could be done better

- Due to time constraints I have not written any tests for the checkout process;
- It would also be nice to add an ability to do a checkout only after authentication.

Overall, the current implementation passes PINT and/or PHPStan checks, as well as implements the basic implementation as described in the task.

Feel free to suggest any changes; If I have a motivation and extra time, I will be happy to improve the code!

