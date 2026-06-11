# Lookfork

## Завдання 1 
Файл `dev/get_companies.php [10-39]`). В цьому завданні виконується функція яка 
отримує список компаній по відповідальному менеджеру. Я додав 3 варіації фільтра: 
- по одному відповідальному (в фільтр передається один ID)
- по кільком відповідальним (в фільтр передається список ID)
- по діапазону відповідальних (в фільтр передається діапазон ID ВІД і ДО)

Необхідно в змінних `$responsibleIdOne` та `$responsibleIdTwo` вказати коректні ID.  
Достатньо просто вказати змінні і відкрити сторінку
```
https://bitrix.lookfort.com/_dev_/get_companies.php
```
Функція `getCompanyIds` знаходиться в `local/php_interface/include/functions.php`


## Завдання 2
Попередньо має бути підготовлений Google Sheet із тестовими данними
![img.png](img/img.png)
Файл `dev/sheet_export.php` в якому запускається класс який:
1) Зчитує перші дві колонки із Google Sheet. Тому необхідно передати ідентифікатор
   документа в змінну `$spreadsheetId`
2) З отриманних данних - створює SPA сутності
3) Генерує локальний `.xls` файл в якому вже зберігається публічне посилання на кожну SPA сутність

Достатньо просто вказати `$spreadsheetId` і відкрити сторінку. В результаті буде повернути 
посилання на згенерований файл
```
https://bitrix.lookfort.com/_dev_/sheet_export.php
```
Клас знаходиться в `local/php_interface/include/clases/BitrixSheetImporter.php`


## Завдання 3
Ендпоінт було реалізовано з допомогою кастомного Bitrix REST API. Для цього був реалізований клас для 
кастомного API (файл `local/php_interface/include/events/CustomRestAPI.php`)
Для роботи кастомного Bitrix REST API треба створити "Inbound webhook" і підключити в ньому API, 
задавши відповідні права
![img_1.png](img/img_1.png)
 
Достатньо просто вказати в `$webhookUrl` цей webhook і відкрити сторінку (`$responsibleIdOne` та `$responsibleIdTwo`
вже вказані в файлі згідно завдання 1)
```
https://bitrix.lookfort.com/_dev_/get_companies.php
```

## Завдання 4
OpenCart MVC-файли (розміщуються в установці OpenCart):
- `open_cart/model/order.php`
- `open_cart/controller/order.php`

В класі моделі прописаний SQL запит який витягує з таблиці `order` всі сутності 
з полем `order_id`. А в контроллері вже данна модель обробляється і вертає результат 
у вигляді масива.
