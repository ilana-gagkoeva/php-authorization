<?
// controller
$page = $_GET['id'];
// var_dump($_POST);
// коммент с формы
$comment = '';
// массив ошибок
$errors = [];
$username = $user['name'];
// опубликован ли коммент

// массив готовых комментариев который мы получаем с базы данных
$comments = [];
// код для формы создания комментария
// если мы получаем метод пост и в пост есть name goComment, то тогда мы начинаем проверку
if (isset($_POST['goComment'])) {

    $comment = trim($_POST['comment']);
    // если поле пустое = ошибка
    if ($comment === '') {
        array_push($errors, "Не все поля заполнены");
    }
    // проверка длины поля

    $commentLength = mb_strlen($comment);
    if ($commentLength < 3 ||  $commentLength > 500) {
        array_push($errors, "Неправильная длина поля. комментарий должен быть не более 500 символов и не менее 3");
    } else if (count($errors) === 0) {
        // запрос на добавление нового коммента
        $query = $db->prepare("INSERT INTO `comments` (page, comment, username) VALUES (:page, :comment, :username)");
        $query->execute([
            'page' => $page,
            'comment' => $comment,
            'username' => $username
        ]);
        // переход на ту же страницу
        redirect('post.php?id=' . $page);
    }
}
