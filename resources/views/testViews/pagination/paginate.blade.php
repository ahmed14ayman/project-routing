@foreach ($comments as $comment )
  {{ $comment->body }}
  --------------------<br>
@endforeach
{{ $comments->links() }}