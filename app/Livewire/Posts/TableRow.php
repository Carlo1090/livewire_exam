<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Livewire\Component;

class TableRow extends Component
{
public Post $post;

    public function archive(){
        $this->post->update(['is_archived' => true]);
    }
}
