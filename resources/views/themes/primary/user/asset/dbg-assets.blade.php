{{-- Quick diagnostic: visit this page while logged in as Sabbir --}}
@php
    $user = auth()->user();
    if (!$user) { echo json_encode(['error' => 'NOT AUTHENTICATED']); exit; }

    $images = App\Models\Image::where('user_id', $user->id)
        ->orderBy('id','desc')
        ->limit(50)
        ->get(['id','title','status','type','thumb']);

    $mapped = $images->map(function($img) {
        $s = 'draft';
        if ($img->status == 0) $s = 'pending';
        elseif ($img->status == 1) $s = 'approved';
        elseif ($img->status == 2) $s = 'rejected';
        return ['id'=>$img->id,'status_db'=>$img->status,'status_js'=>$s,'thumb_url'=>smartImageUrl($img->thumb)];
    });

    echo "<pre>";
    echo "User: {$user->id} / {$user->firstname} {$user->lastname}\n";
    echo "Total assets: " . $images->count() . "\n\n";
    echo "Pending:   " . $images->where('status',0)->count() . "\n";
    echo "Approved:  " . $images->where('status',1)->count() . "\n";
    echo "Rejected:  " . $images->where('status',2)->count() . "\n\n";
    echo "Sample data (first 5):\n";
    foreach ($mapped->take(5) as $a) {
        echo "  id={$a['id']} db_status={$a['status_db']} js_status={$a['status_js']}\n";
        echo "    thumb_url={$a['thumb_url']}\n";
    }
    echo "</pre>";
    exit;
@endphp
