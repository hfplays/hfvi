<?php
$currentAdSettings = $adSettings ?? [
    'desktopEnabled'      => true,
    'desktopLeftEnabled'  => true,
    'desktopRightEnabled' => true,
    'desktopLeftCount'    => 3,
    'desktopRightCount'   => 3,
    'responsiveAds'       => [
        ['id' => 'narrow', 'enabled' => true, 'count' => 1, 'positions' => ['top']],
        ['id' => 'medium', 'enabled' => true, 'count' => 2, 'positions' => ['top', 'bottom']],
        ['id' => 'wide', 'enabled' => true, 'count' => 3, 'positions' => ['top', 'bottom']],
    ],
];

$side               = $adSide ?? 'left';
$placement          = $adPlacement ?? '';
$desktopSideEnabled = $side === 'left'
    ? ! empty($currentAdSettings['desktopLeftEnabled'])
    : ! empty($currentAdSettings['desktopRightEnabled']);
$desktopSideCount   = $side === 'left'
    ? (int) ($currentAdSettings['desktopLeftCount'] ?? 3)
    : (int) ($currentAdSettings['desktopRightCount'] ?? 3);
$mobilePlacement    = $side === 'left' ? 'top' : 'bottom';

$responsiveSlotPlans = [];
$maxResponsiveCount  = 0;
$mobileGroupList     = [];

foreach ($currentAdSettings['responsiveAds'] as $profile) {
    $visibleSlots = [];
    if (! empty($profile['enabled']) && in_array($mobilePlacement, $profile['positions'] ?? [], true)) {
        $count = (int) ($profile['count'] ?? 0);
        for ($idx = 0; $idx < $count; $idx += 1) {
            $visibleSlots[] = $idx;
        }
        if ($count > $maxResponsiveCount) {
            $maxResponsiveCount = $count;
        }
        if ($visibleSlots !== []) {
            $mobileGroupList[] = 'ads-mobile-' . $profile['id'] . '-group';
        }
    }
    $responsiveSlotPlans[] = [
        'id'           => (string) $profile['id'],
        'visibleSlots' => $visibleSlots,
    ];
}

$shouldRenderAds    = $desktopSideEnabled || $maxResponsiveCount > 0;
$adCount            = max($desktopSideEnabled ? $desktopSideCount : 0, $maxResponsiveCount);
$mobileGroupClasses = implode(' ', $mobileGroupList);
?>
<?php if ($shouldRenderAds): ?>
  <div class="page-side-ad-group page-side-ad-group-<?= esc($side) ?> <?= $placement !== '' ? 'page-side-ad-group-' . esc($placement) : '' ?> <?= esc($mobileGroupClasses) ?>">
    <?php for ($adIndex = 0; $adIndex < $adCount; $adIndex += 1): ?>
      <?php
      $desktopSlotEnabled = $desktopSideEnabled && $adIndex < $desktopSideCount;
      $rangeClassesList   = [];
      foreach ($responsiveSlotPlans as $plan) {
          if (in_array($adIndex, $plan['visibleSlots'], true)) {
              $rangeClassesList[] = 'ads-mobile-' . $plan['id'] . '-visible';
          }
      }
      $mobileRangeClasses = implode(' ', $rangeClassesList);
      ?>
      <aside class="page-side-ad page-side-ad-<?= esc($side) ?> <?= $placement !== '' ? 'page-side-ad-' . esc($placement) : '' ?> ads-desktop-<?= $desktopSlotEnabled ? 'enabled' : 'disabled' ?> <?= esc($mobileRangeClasses) ?> page-side-ad-slot-<?= $adIndex + 1 ?>" aria-label="Advertisement">
        <div
          class="page-side-ad-slot"
          data-ad-slot="<?= esc($side) ?>-<?= $adIndex + 1 ?>"></div>
      </aside>
    <?php endfor; ?>
  </div>
<?php endif; ?>
