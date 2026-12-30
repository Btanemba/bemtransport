<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Mobile app installation

On HTTPS, public and portal pages show an **Install App** button for iPhone/iPad and Android browsers. Android uses the browser's native install prompt when available, otherwise shows browser-menu instructions. iPhone/iPad users receive Safari **Share > Add to Home Screen** instructions. The button is hidden when running as an installed app, or after installation is accepted in the current page.

The installed app opens `/admin`. Installation availability is controlled by the browser; this feature does not add offline support or cache authenticated pages. Test installation on real devices over HTTPS (localhost is suitable for local UI testing).

Android, Apple home-screen icons and browser favicons use the bus artwork in `public/images`. Icon URLs are versioned to avoid reusing the previous artwork; existing iPhone shortcuts may need to be removed and added again to refresh their icon.

Users receive page updates on their next visit or reload without reinstalling. The install button's script and stylesheet use file modification timestamps to invalidate browser caches on deployment. There is no in-app update notification; installed app name/icon refreshes depend on the browser and operating system.

## Passenger account approval

Run `php artisan migrate` before using this feature. Existing and administrator-created accounts remain approved; new self-registered passengers must complete their profile and await review.

Administrators can select **Review account** in People to inspect the passenger's ID or passport number and open the uploaded identification document. They can approve the account, request more information, ask the passenger to visit the office, or reject the application, with an optional message. Status changes are emailed to the passenger; configure mail delivery to enable notifications. Passengers asked for more information can update their profile, which returns the account to pending review. Only approved passengers can access dashboard services and request a bus card.

Person profiles require the number matching the selected identification type (National ID or Passport) and an ID document (PDF or image, up to 10 MB). An existing ID document can be retained when editing; removing it requires a replacement.

Deleting a person also deletes their linked user account after running `php artisan migrate`. Existing deletion restrictions for related records still apply. Previously unlinked user accounts are not automatically removed.

## Bus card requests

Run `php artisan migrate` before using this feature.

- Set up an active, positive-priced pass type with code `CARD` before accepting new or replacement card requests. Its price and currency are captured on each request.
- Passengers use **My bus card** in the sidebar to submit a request with an optional note and view its payment status. Cash is paid to BEM Transport staff; online payment is not yet available.
- A passenger can have only one pending request and cannot request another card while they have an active card.
- Administrators use **Bus Card Requests** (with a pending count) to review requests and record cash received, including an optional receipt reference. The amount, currency, confirmer, and confirmation time are retained.
- The card requests list defaults to the current month; select another month to review older requests. Request counts use the request date, while the cash summary includes confirmed cash payments by payment date, grouped by currency.
- A confirmed payment is required before a new card assignment, including direct assignments through **Bus cards**. Requests pending when the payment migration is applied are exempt; existing active cards are unaffected.
- An unpaid request may be rejected. A request with a recorded payment cannot be rejected until a refund process is implemented.
- **Allocate card** opens the existing card registration form with the passenger selected and status set to active.
- Saving a new or existing active card for a passenger approves their pending request and records the card, administrator, and processing time in the same transaction. Existing unassigned cards can also be allocated through **Bus cards > Edit**.
- Rejected requests stay in history; the passenger may submit a new request.

## Travel pass coverage

Run `php artisan migrate` before using this feature. In **Routes**, classify each whole route as City or County. A City pass covers all City routes; a County pass covers both City and County routes. A route that crosses the city boundary must be classified as County; this system cannot cover only its city section. Route additions and reclassifications apply to existing passes. Existing routes remain unspecified until reviewed, and are not covered until classified.

Existing fares and issued passes without coverage remain unspecified. New passenger passes retain their fare's City or County coverage at purchase; changing the selected pass type on a pending purchase replaces it. Historical route selections remain stored but are no longer used for coverage, and routes referenced by them cannot be deleted. The `CARD` fee is not a travel pass and does not require coverage. Boarding enforcement is not yet implemented.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
