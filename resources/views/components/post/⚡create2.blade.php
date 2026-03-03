<?php
 
use Livewire\Component;

use App\Models\User;
 
new class extends Component {
    public $title = '';
 
    public function save()
    {
        // Save logic here...
    }

    public function mount($title){
        // $this->title=$title;

        // dump($this->title);
        //dump(User::all());
    }

    public function render(){

        return $this->view([
            "users"=>User::all()
        ])->title("Users");
    }


};


?>
 
<div>
    <input wire:model="title" type="text">
    <button wire:click="save">Save Post</button>
    
    <ul>
        @foreach($users as $user)
            <li>{{$user->name}}</li>
        @endforeach
    </ul>

</div>