```php
/*src/Security/CsrfHelper.php*/
<?php
declare(strict_types=1);

namespace App\Security;

class CsrfHelper
{
    private const SESSION_KEY = '_csrf_token';

    /**
     * Отримання або генерація CSRF-токена для поточної сесії
     */
    public static function getToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION[self::SESSION_KEY])) {
            // Генерація 32 криптографічно безпечних псевдовипадкових байтів
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Валідація надісланого з форми CSRF-токена
     */
    public static function validate(?string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $sessionToken = $_SESSION[self::SESSION_KEY] ?? null;

        if (!$sessionToken || !$token) {
            return false;
        }

        // Порівняння за сталий час для захисту від Timing Attacks
        return hash_equals($sessionToken, $token);
    }
}
```

```php
/*Оновленний лістенінг методу findAllByUser*/
    public function findAllByUser(int $userId, int $page = 1, int $perPage = 5): array
    {
        $offset = ($page - 1) * $perPage;

        // Один ефективний SQL-запит із об'єднанням таблиць замість N+1 окремих звернень
        $sql = "SELECT 
                    t.id, 
                    t.user_id, 
                    t.title, 
                    t.is_completed, 
                    t.deadline, 
                    t.created_at, 
                    t.updated_at,
                    u.username AS author_name 
                FROM tasks t 
                LEFT JOIN users u ON t.user_id = u.id 
                WHERE t.user_id = :user_id 
                ORDER BY t.created_at DESC 
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $tasks = [];
        while ($row = $stmt->fetch()) {
            $tasks[] = new Task(
                id: (int) $row['id'],
                userId: (int) $row['user_id'],
                title: $row['title'],
                isCompleted: (bool) $row['is_completed'],
                deadline: $row['deadline'],
                createdAt: $row['created_at'],
                updatedAt: $row['updated_at'],
                authorName: $row['author_name'] ?? null
            );
        }

        return $tasks;
    }
```
## Фрагмент файлу storage/logs/app.log

```text
[2026-11-26 08:52:03] [ERROR] SQLSTATE[HY093]: Invalid parameter number {"file":"C:\\xampp\\htdocs\\task_manager\\src\\Repositories\\UserRepository.php","line":21,"trace":"#0 C:\\xampp\\htdocs\\task_manager\\src\\Repositories\\UserRepository.php(21): PDOStatement->execute(Array)\n#1 C:\\xampp\\htdocs\\task_manager\\src\\Services\\AuthService.php(29): App\\Repositories\\UserRepository->findByUsernameOrEmail('admin')\n#2 C:\\xampp\\htdocs\\task_manager\\src\\Controllers\\AuthController.php(35): App\\Services\\AuthService->authenticate('admin', '12345')\n#3 C:\\xampp\\htdocs\\task_manager\\src\\Router.php(41): App\\Controllers\\AuthController->login()\n#4 C:\\xampp\\htdocs\\task_manager\\public\\index.php(89): App\\Router->dispatch('POST', '\/login')\n#5 {main}"}
```
# Контрольні запитання
1) Чому використання алгоритмів MD5 та SHA-256 є неприпустимим для збереження паролів, і завдяки яким властивостям алгоритм Bcrypt (password_hash) ефективно протидіє зламу на відеокартах (GPU)?

MD5 і SHA-256 створені для швидкої перевірки цілісності, тому їхня швидкість є недоліком: GPU перебирають мільярди хешів за секунду, а для стандартних хешів існують райдужні таблиці. Bcrypt навмисно повільний: параметр cost регулює складність (кожна одиниця подвоює час обчислення). Він також автоматично додає унікальну випадкову сіль до кожного хешу, що робить райдужні таблиці марними.

2) Поясніть механізм атаки Cross-Site Request Forgery (CSRF). Як патерн Synchronizer Token Pattern захищає POST-запити, і чому токени обов’язково перевіряти через hash_equals()?

CSRF змушує авторизований браузер жертви надіслати небажаний запит на довірений сайт, а браузер автоматично додає сесійну cookie. Synchronizer Token Pattern захищає так: сервер генерує випадковий токен, зберігає його в сесії та вставляє у приховане поле форми, а при POST-запиті порівнює токен із форми зі значенням у сесії. Зловмисник не знає цього токена і не може прочитати його з іншого домену, тому підробити запит не може. Порівнювати треба через hash_equals(), бо === зупиняється на першому незбіглому символі, і це дозволяє підібрати токен за різницею в часі відповіді (Timing Attack), тоді як hash_equals() виконується за сталий час.

3) У чому полягає різниця між збереженим (Stored) та відображеним (Reflected) XSS? Чому дані слід екранувати безпосередньо у представленні (View), а не перед збереженням у базу?

Stored XSS: шкідливий скрипт зберігається в базі даних і виконується у всіх, хто відкриває сторінку з цими даними. Reflected XSS: скрипт передається в параметрах URL і одразу повертається сервером у відповіді, без збереження. Дані слід екранувати у представленні, бо екранування залежить від контексту виведення, а не від самих даних. У базі вони мають лишатися оригінальними, інакше їх можна спотворити, екранувати двічі або зробити непридатними для інших контекстів.

4) Яку загрозу несе атака Session Fixation (фіксація сесії)? Яка функція PHP і в який конкретний момент часу запобігає цій атаці?

Зловмисник змушує жертву увійти з відомим йому ідентифікатором сесії, після чого може користуватися авторизованою сесією без пароля. Захищає функція session_regenerate_id(true), яку викликають одразу після успішної автентифікації (після password_verify(), перед записом даних користувача в сесію). Параметр true видаляє стару сесію.

5) Що таке проблема N+1 запитів до бази даних і яким чином використання оператора SQL LEFT JOIN у TaskRepository дозволяє її усунути?

Проблема N+1: один базовий запит отримує N сутностей, а потім у циклі для кожної виконується окремий запит за зв'язаними даними, тож загалом виходить N + 1 запит. Це створює мережеві затримки та перевантажує пул з'єднань. У TaskRepository::findAllByUser() LEFT JOIN об'єднує таблиці tasks і users в одному запиті, тому ім'я автора приходить разом із завданням, і замість N + 1 виконується один запит.
