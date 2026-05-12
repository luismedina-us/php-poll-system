<div class="position-fixed bottom-0 end-0 p-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="fw-semibold mb-3"><?= $data["poll"]["question"]; ?></div>


            <?php if(has_voted($data["poll"]["id"])): ?>

                <div class="alert alert-success py-2">You already vote!</div>

            <?php else: ?>
                <form action="vote.php" method="POST" class="vstack gap-2">
                    <input type="hidden" name="poll_id" value="<?= (int)$data["poll"]["id"]; ?>">

                    <?php foreach($data["options"] as $o): ?>

                        <div class="form-check mb-1">
                            <input 
                                type="radio" 
                                class="form-check-input" 
                                name="option_id" 
                                id="opt<?= (int)$o["id"] ?>" 
                                value="<?= (int)$o["id"] ?>"
                            >
                            <label 
                                for="opt<?= (int)$o["id"] ?>" 
                                class="form-check-label">
                                <?= $o["label"]; ?>
                            </label>
                        </div>

                    <?php endforeach; ?>


            <?php endif; ?>

                <button class="btn btn-primary btn-sm mt-2 w-100" type="submit">Vote</button>
            </form>
        </div>
    </div>
</div>