<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in Twitter</title>
</head>
<body>
<?php
$con = mysqli_connect("127.0.0.1","root", "", "twitter");
if (!$con) {
    $error = mysqli_connect_error();
    echo "<script>console.error('Connection failed: ". addslashes($error) ."');</script>";
    die();
} else {
    echo "<script>console.log('Connected successfully');</script>";
}
$select = "SELECT * FROM  `sign`";
$result = mysqli_query($con, $select);

$insert = "INSERT INTO tweets (name, number) VALUES ('{$_GET['name']}', '{$_GET['number']}')";
$result_insert = mysqli_query($con, $insert);
?>


    <div class="col-12" style="background: red; height: 90vh; display: flex;">
        <div class="col-7" style="background: rgba(0, 221, 255, 1); justify-content: center; align-items: center; display: flex;">
            <img src="img/logo.png" alt="" style="height: 15rem;">
        </div>

        <div class="col-5" style="background: white; display: flex; align-items: center;">
            <div class="col-7" style="height: 25rem; display: block;">
                <div class="col" style="height: 7rem; display: flex;">
                    <img src="img/logo2.png" alt="" style="height: 4rem;">
                </div>
                <div class="col" style="height: 3rem; display: flex;">
                    <h3>Создайте учетную запись</h3>
                </div>

                <form action="insert.php" method="GET">

                <div class="col" style="height: 4rem; display: flex;">
                    <input type="text" name="name" placeholder="Имя" style="height: 2.5rem; border: 1px solid gray; width: 100%; border-radius: 5px;">
                </div>
                <div class="col" style="height: 4rem; display: flex;">
                    <input type="text" name="number" placeholder="Телефон" style="height: 2.5rem; border: 1px solid gray; width: 100%; border-radius: 5px;">
                </div>

                <div class="col" style="height: 4rem; display: flex;">
                    <button style="height: 2.5rem; border: 1px solid gray; width: 13rem; border-radius: 5px; background: blue; color: white;">Зарегистрироваться</button>
                </div>

                </form>

            </div>
        </div>
    </div>
    <div class="col" style="height: 10vh;">
        <p style="font-size: 20px; color: gray;">
            О нас
        Справочный центр
        Условия предоставления услуг
        Политика конфиденциальности
        Политика в отношении файлов cookie
        Информация о рекламе
        Блог
        Статус
        Работа
        Ресурсы бренда
        Реклама
        Маркетинг
        Твиттер для бизнеса
        Разработчикам
        Каталог
        Настройки
        © Twitter, Inc., 2021.
    </p>
    </div>
    
    
</body>
</html>