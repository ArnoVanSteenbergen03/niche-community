<h1 class="character__title"><?= $title ?></h1>

<form class="character__search-form" method="GET" action="/characters">
    <label class="form__label" for="search">Search by name:</label>
    <input class="form" type="text" id="search" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Enter character name...">
    <button class="form__button" type="submit">Search</button>
    <?php if (!empty($_GET['search'])): ?>
        <a class="form__clear" href="/characters">Clear Search</a>
    <?php endif; ?>
</form>

<?php if (!empty($_GET['search'])): ?>
    <p class="character__search-info">
        Searching for:
                        "<?= htmlspecialchars($_GET['search']) ?>"</p>
<?php endif; ?>

<?php if (empty($characters)): ?>
    <p class="character__search-info">No characters found.</p>
<?php else: ?>
    <p class="character__search-info">Found
        <?= count($characters) ?>
        character(s)</p>

    <?php foreach ($characters as $character): ?>
        <div class="character__card">
            <h3 class="card__title"><?= htmlspecialchars($character['name']) ?></h3>
            <p class="card__info">
                <strong>Species:</strong>
                <?= htmlspecialchars($character['species']) ?>
            </p>
            <p class="card__info">
                <strong>Homeworld:</strong>
                <?= htmlspecialchars($character['homeworld']) ?>
            </p>
            <p class="card__info">
                <strong>Faction:</strong>
                <?= htmlspecialchars($character['faction']) ?>
            </p>
            <p class="card__info">
                <strong>Force Sensitive:</strong>
                <?= $character['force_sensitive'] ? 'Yes' : 'No' ?>
            </p>
            <p class="card__info">
                <strong>Description:</strong>
                <?= htmlspecialchars($character['description']) ?>
            </p>
            <p class="card__info">
                <strong>Views:</strong>
                <?= $character['views_count'] ?>
            </p>
            <p class="card__info">
                <strong>Likes:</strong>
                <?= $character['likes_count'] ?>
            </p>
            <p class="card__info">
                <strong>Added:</strong>
                <?= date('M j, Y', strtotime($character['created_at'])) ?>
            </p>
            <?php if ($character['created_by_username']): ?>
                <p class="card__info">
                    <strong>Added by:</strong>
                    <?= htmlspecialchars($character['created_by_username']) ?>
                </p>
            <?php endif; ?>
            <a class="card__link" href="/characters/detail/<?= $character['id'] ?>">View Details</a>

            <hr>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

