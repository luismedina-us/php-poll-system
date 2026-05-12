<?php

 $db = pdo();

 $error = "";

 if($_SERVER["REQUEST_METHOD"] === "POST"){
    $q = $_POST["question"];
    $labels = array_values (array_filter(array_map("trim", $_POST["options"] ?? [])));

    if($q === "" || count($labels) < 2) {
        $error = "Enter a question and at least two options...";
    } else {
        $db->beginTransaction();

        try{

            $st = $db->prepare("INSERT INTO polls (question) VALUES (?)");
            $st->execute([$q]);

            $pid = (int)$db->lastInsertId();

            $st = $db->prepare("INSERT INTO poll_options (poll_id, label) VALUES (?, ?)");

            foreach($labels as $l){
                $st->execute([$pid, $l]);
            }

            $act_poll = $db->$db->prepare("UPDATE settings SET current_poll_id=? WHERE id=1")->execute([$pid]);

            $db->commit();

            header("Location: resultados.php"); 

            exit;

        } catch (Throwable $e){
            $db->rollBack();
            $error = "Error for create the poll...";
        }
    }
}

?>

<?php if($error): ?>
    <div class="alert alert-danger py-2"><?= $error ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form class="vstack gap-2" method="post">
            <div class="form-floating">
                <input type="text" id="question" name="question" placeholder="Question" required class="form-control">
                <label for="question">Question</label>
            </div>
            <?php for($i = 1; $i <= 5; $i++): ?>
                <input type="text" name="options[]" placeholder="Option <?= $i ?>" class="form-control">
            <?php endfor; ?>
            <button class="btn btn-primary mt-2" type="submit">Create poll</button>
        </form>
    </div>
</div>
<div class="mt-3">
    <a href="resultados.php" class="btn btn-primary btnsm">See results</a>
    <a href="index.php" class="btn btn-outline-secondary btnsm">Home</a>
</div>