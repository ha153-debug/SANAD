<!DOCTYPE html>
<html lang="ar" dir="rtl">

    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f7f4;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }

    .login-box {
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        width: 350px;
        max-width: 95%;
        box-sizing: border-box;
        box-shadow: 0 4px 15px #00000020;
    }

    h1 {
        color: #176b52;
        text-align: center;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #176b52;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background-color: #11523e;
    }
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - سند</title>
</head>
<body>

    <div class="login-box">

        <h1>سند | SANAD</h1>
        <h2>تسجيل الدخول</h2>

        <form>
            <label>البريد الإلكتروني</label>
            <input type="email">

            <br><br>

            <label>كلمة المرور</label>
            <input type="password">

            <br><br>

            <button type="button">تسجيل الدخول</button>
        </form>

    </div>

</body>
</html>
