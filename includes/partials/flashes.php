<?php
$flashIcons = ['success' => '✓', 'error' => '!', 'info' => 'i'];
foreach (take_flashes() as $flash):
    $type = isset($flashIcons[$flash['type']]) ? $flash['type'] : 'info';
?>
    <div class="flash flash--<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
        <span class="flash__icon" aria-hidden="true"><?= $flashIcons[$type] ?></span>
        <p class="flash__text"><?= e($flash['message']) ?></p>
        <button type="button" class="flash__close" data-dismiss aria-label="關閉">×</button>
    </div>
<?php endforeach; ?>
