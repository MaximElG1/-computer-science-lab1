# E2. Аутентификация и доступ к отчёту

[К указателю](../evidence-index.md)

## E2.1

```php
if (!isset($session['user_id'])) {
    return response(401, ['error' => 'authentication_required']);
}
$user = findUserById($session['user_id']);
```

> Сессия создаётся после штатной проверки учётных данных, logout удаляет сессию на сервере. По этому фрагменту нельзя установить срок сессии, атрибуты cookie, rate limit и наличие MFA.

## E2.2

```php
$report = findReportById($request->route('report_id'));
return response(200, $report);
```

> После E2.1 и до возврата в показанном обработчике нет проверки владельца, группы, разрешённой роли или выбора разрешённых полей.

## E2.3

```php
if ($user['role'] !== 'teacher') {
    return response(403, ['error' => 'forbidden']);
}
$report = findReportById($request->route('report_id'));
setGrade($report['id'], $request->json('grade'));
```

> Есть проверка общей роли. Проверки назначения преподавателя группе отчёта и диапазона оценки в показанном полном обработчике нет.
