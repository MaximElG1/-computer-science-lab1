# E4. API и изменяющие действия

[К указателю](../evidence-index.md)

## E4.1

```html
<form method="POST" action="/profile/contact">
  <input name="contact">
  <button type="submit">Сохранить</button>
</form>
```

> В модели используется cookie-сессия. Полный обработчик сверяет наличие сессии, проверяет формат contact и сохраняет контакт для session.user_id. Проверки CSRF-токена, Origin/Referer и Fetch Metadata нет; атрибут cookie SameSite не задан явно.

## E4.2

> `PATCH /api/profile`: разрешённое пользовательское поле по политике - display_name.

```php
$updates = $request->json();
updateUser($session['user_id'], $updates);
```

> Функция updateUser в этом кейсе записывает все переданные поля, включая role и group_id; разрешённого списка полей нет.

## E4.3

```json
{"id":501,"owner_id":101,"group_id":"G1","title":"Учебный отчёт","contact":"synthetic-contact","internal_note":"служебная заметка"}
```

> HTTPS включён, но не решает задачи авторизации и минимизации ответа. CORS ограничен origin учебного интерфейса; это не доказательство объектной защиты API.

## E4.4

> В документации написано «защита от частых запросов». Значения лимитов и серверная конфигурация не приложены.
