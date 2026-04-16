<?
include "./controllers/commentaries.php";
$perPage = 5;
// берем текущую страницу, если не указано, то это первая страница
$pageC = $_GET['pageC'] ?? 1;
// вычисляем кол-во постов, которое нужно пропустить
// для первой страницы нужно пропустить 0 постов, поэтому начинаем с 0
$offset = ($pageC - 1) * $perPage;
// запрос на получение всех коммов использую fetchAll()
$comments = $db->query("SELECT * FROM `comments` WHERE page= $page ORDER BY createdAt DESC LIMIT $perPage OFFSET $offset")->fetchAll();

?>
<div class="comments">
    <? if ($user) : ?>
        <div class="for-auth">
            <h3>Оставить комментарий</h3>
            <!-- форма должна обрабатывать контроллером.
         -->
            <form action="<?= "post.php?id=" . $page; ?>" class="comment-form" method="post">
                <!-- при отправке формы мы на указанный адрес уйдем методом post и переменная page потеряется,
            чтобы этого не произошло, мы отправляем эту переменную скрытым input-ом (на стр не видно тк type="hidden")
        через атрибут value -->
                <input type="hidden" name="page" value="<?= $page; ?>">
                <!-- http://education-blog-main/post.php?id=23 если посмотреть в адресной строке, то мы видим, что у каждого коммента есть айди -->
                <!-- этот айди нам нужно получать, хранить, а зачем использовать в нашей форме. чтобы комментарии отображались только под нужными постами -->
                <ul>
                    <li>
                        <label for="msg">Напишите ваш комментарий:</label>
                        <br>
                        <textarea id="msg" name="comment" rows="4"></textarea>
                    </li>
                </ul>
                <div class="err">
                    <? foreach ($errors as $err) : ?>
                        <?= $err ?? '' ?>
                    <? endforeach; ?>
                </div>


                <button type="submit" name="goComment" class="btn">Отправить</button>
            </form>
        </div>
    <?php endif; ?>
    <!-- вывод всех комментов если их не 0 -->
    <? if (count($comments) > 0) : ?>
        <!-- задаю айди для создания прокрутки вниз к коммам если переходим на следующую страницу -->
        <div class="all-comments" id="comments-id">
            <h3>
                Все комментарии к посту:
            </h3>
            <!-- вывод через foreach комментариев -->
            <? foreach ($comments as $comment) : ?>
                <h3>Комментарий пользователя</h3>
                <!-- дата создания -->
                <p><?= $comment['createdAt'] ?></p>
                <!-- юзернейм -->
                <p> <b><?= $comment['username'] ?></b> </p>
                <!-- текст комментария -->
                <div class="text">

                    <?= $comment['comment'] ?>
                </div>
                <br>
                <br>
            <? endforeach; ?>
        </div>

    <? endif; ?>

    <?php


    // выполняем запрос и получаем кол-во строк
    $commentsCount = $db->query("SELECT * FROM `comments` WHERE page= $page ORDER BY createdAt DESC")->rowCount();

    // вычисляем номер последней страницы, округляем в большую сторону дробную часть
    $lastPage = ceil($commentsCount / $perPage);
    ?>
    <nav>
        <?php if ($pageC == 1) : ?>
            <span>Prev</span> |
        <?php else : ?>
            <a href="<?= "post.php?id=" . $page . "&pageC=" . $pageC - 1 . "#comments-id" ?>">Prev</a> |
        <?php endif; ?>

        <?php for ($i = 1; $i <= $lastPage; $i++) : ?>
            <?php if ($pageC == $i) : ?>
                <span><b><?= $i ?></b></span> |
            <?php else : ?>
                <a href="<?= "post.php?id=" . $page . "&pageC=" . $i . "#comments-id" ?>"><?= $i ?></a> |
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pageC >= $lastPage) : ?>
            <span>Next</span>
        <?php else : ?>
            <a href="<?= "post.php?id=" . $page . "&pageC=" . $pageC + 1 . "#comments-id" ?>">Next</a>
        <?php endif; ?>
    </nav>



</div>