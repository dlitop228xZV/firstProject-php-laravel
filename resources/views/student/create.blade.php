<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        form {
            background-color: #ffffff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }

        input {
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            color: #111827;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #9ca3af;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        button {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: background-color 0.2s, border-color 0.2s;
        }

        button[type="submit"] {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            margin-top: 4px;
        }

        button[type="submit"]:hover {
            background-color: #1d4ed8;
        }

        button[type="reset"] {
            background-color: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        button[type="reset"]:hover {
            background-color: #f9fafb;
        }
    </style>
</head>
<body>
<form action="">
    <label>Имя
        <input type="text" placeholder="Ivan">
    </label>

    <label>Фамилия
        <input type="text" placeholder="Ivanov">
    </label>

    <label>Email
        <input type="text" placeholder="email@gmail.com">
    </label>

    <label>Phone
        <input type="tel">
    </label>

    <label>Имя
        <input type="text" placeholder="Ivan">
    </label>

    <label>Дата рождения
        <input type="date">
    </label>

    <button type="submit">Добавить студента</button>
    <button type="reset">Заполнить заново</button>
</form>
</body>
</html>
