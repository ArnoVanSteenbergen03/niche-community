<h1 class="detail__title"><?= htmlspecialchars($character['name']) ?></h1>

<p>
    <a class="detail__link" href="/characters">← Back to Characters</a>
</p>

<h3 class="detail__subtitle">Character Information</h3>
<p class="detail__info">
    <strong>Species:</strong>
    <?= htmlspecialchars($character['species'] ?? 'Unknown') ?>
</p>
<p class="detail__info" >
    <strong>Homeworld:</strong>
    <?= htmlspecialchars($character['homeworld'] ?? 'Unknown') ?>
</p>
<p class="detail__info">
    <strong>Faction:</strong>
    <?= htmlspecialchars($character['faction']) ?>
</p>
<p class="detail__info">
    <strong>Force Sensitive:</strong>
    <?= $character['force_sensitive'] ? 'Yes' : 'No' ?>
</p>

<?php if (!empty($character['description'])): ?>
    <h3 class="detail__subtitle">Description</h3>
    <p class="detail__info"><?= nl2br(htmlspecialchars($character['description'])) ?></p>
<?php endif; ?>

<h3 class="detail__subtitle">Statistics</h3>
<p class="detail__info">
    <strong>Views:</strong>
    <?= number_format($character['views_count']) ?>
</p>
<p class="detail__info">
    <strong>Likes:</strong>
    <?= number_format($character['likes_count']) ?>
</p>
<p class="detail__info">
    <strong>Comments:</strong>
    <?= count($comments) ?>
</p>

<h3 class="detail__subtitle">Additional Information</h3>
<?php if ($character['created_by_username']): ?>
    <p class="detail__info">
        <strong>Added by:</strong>
        <?= htmlspecialchars($character['created_by_username']) ?>
    </p>
<?php endif; ?>
<p class="detail__info">
    <strong>Added on:</strong>
    <?= date('F j, Y', strtotime($character['created_at'])) ?>
</p>

<h3 class="detail__subtitle">Comments (<?= count($comments) ?>)</h3>
<?php if (empty($comments)): ?>
    <p class="detail__comment">No comments yet.</p>
<?php else: ?>
    <?php foreach ($comments as $comment): ?>
        <div>
            <p class="detail__info">
                <strong><?= htmlspecialchars($comment['username']) ?></strong>
                -
                <?= date('M j, Y \a\t g:i A', strtotime($comment['created_at'])) ?>
            </p>
            <p class="detail__info"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
            <hr>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

