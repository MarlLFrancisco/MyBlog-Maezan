@extends('template.main')

@section('title', "MyBlog: Blog Details")

@section('content')
    <!--HELLO TE, PARA TO SA DELETE NATINN. IKAW NALANG MAGLAGAY DEPENDE SA GAWA MO PERO AYAN NA CODE THANK UU
    <button type="button" class="btn btn-link text-danger" data-bs-toggle="modal" data-bs-target="#deleteComment{{ $comment->id }}">
        Delete
    </button>
    
    <x-delete
        modalId="deleteComment{{ $comment->id }}"
        title="Delete comment?"
        :message="'Sigurado ka bang gusto mong burahin ang comment na ito?'"
        :action="route('comments.delete', $comment->id)"
        buttonText="Delete"/>
    -->
@endsection