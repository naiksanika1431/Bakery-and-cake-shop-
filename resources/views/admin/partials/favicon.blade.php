@php
    $faviconUser = auth('web')->user();
    $faviconBranch = $faviconUser?->branch;

    if (isset($order) && $order->branch) {
        $faviconBranch = $order->branch;
    }

    if (!$faviconBranch) {
        $faviconBranch = \App\Models\Branch::query()
            ->orderBy('id')
            ->first();
    }

    $faviconVersion = $faviconBranch?->logo
        ? md5($faviconBranch->logo)
        : time();
@endphp

<link rel="icon"
      type="image/x-icon"
      href="{{ asset('favicon.ico') }}?v={{ $faviconVersion }}">