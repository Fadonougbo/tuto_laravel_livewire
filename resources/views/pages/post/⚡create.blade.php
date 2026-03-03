<?php
 
use Livewire\Component;
use Livewire\Attributes\Title;


new class extends Component {

    public string $title = '';
 
    public string $content = '';
 
    public function save()
    {
        $this->validate([
            'title' => 'required|max:255',
            'content' => 'requireds',
        ]);
 
        dd($this->title, $this->content);
    }

    public function render(){

        return $this->view()->title("Test");
    }

};

?>
 
<form wire:submit="save">

    <label>
        Title
        <input type="text" wire:model="title">
        @error('title') <span style="color: red;">{{ $message }}</span> @enderror
    </label>
 
    <label>
        Content
        <textarea wire:model="content" rows="5"></textarea>
        @error('content') <span style="color: red;">{{ $message }}</span> @enderror
    </label>
 
    <button type="submit">Save Post</button>
    <br>

    <a href="/my/post/demo">demo</a>

    <br>

    <a href="{{route("update")}}">update</a>
</form>
