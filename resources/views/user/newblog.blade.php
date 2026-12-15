@extends('template.main')

@section('title', "MyBlog: New Blog")

@section('content')
<style>
    #body_editor i, #body_editor em { font-style: italic; }
    #body_editor s, #body_editor strike, #body_editor del { text-decoration: line-through; }
    #body_editor b, #body_editor strong { font-weight: 700; }
    #body_editor blockquote {
        border-left: 3px solid #adb5bd;
        padding-left: 0.75rem;
        margin: 1rem 0;
        color: #495057;
    }
</style>

<h1>Create Blog</h1>

@if ($errors->any())
<div class="alert alert-danger">
     <ul class="mb-0">
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
     </ul>
</div>
@endif

<div class="row">
     <div class="col-md-12 col-lg-12 col-sm-12">
          <form method="POST" action="{{ route('newblog.submit') }}" id="newBlogForm">
               @csrf

               <div class="mb-3">
                    <label for="input_author" class="form-label">Author</label>
                    <select name="input_author" id="input_author" class="form-select" required>
                         <option value="" disabled @selected(!old('input_author', ($blog ?? null)?->user_id))>Choose Author...</option>
                         @foreach ($Users ?? [] as $user)
                         <option value="{{ $user->id }}"
                              @selected((string) old('input_author', ($blog ?? null)?->user_id) === (string) $user->id)>
                              {{ $user->name }}
                         </option>
                         @endforeach
                    </select>
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="input_cat">Category</label>
                    <select id="input_cat" class="form-select" name="input_cat" required>
                         <option value="" disabled @selected(!old('input_cat', ($blog ?? null)?->category_id))>Choose Category...</option>
                         @foreach($Categories as $category)
                         <option value="{{ $category->id }}"
                              @selected((string) old('input_cat', ($blog ?? null)?->category_id) === (string) $category->id)>
                              {{ $category->display_name ?? $category->name }}
                         </option>
                         @endforeach
                    </select>
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="inputTitle">Title</label><span class="text-danger">*</span>
                    <input type="text" name="input_title" value="{{ old('input_title') }}" class="form-control" id="inputTitle" required>
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="inputDescription">Description</label>
                    <input type="text" name="input_description" value="{{ old('input_description') }}" class="form-control" id="inputDescription">
               </div>

               <div class="mb-4 mt-3">
                    <label class="form-label d-block">Tags</label>
                    <div class="d-flex flex-wrap gap-3">
                         @foreach ($tags ?? [] as $tag)
                         @php $label = ltrim($tag->name, '#'); @endphp
                         <div class="form-check">
                              <input class="form-check-input"
                                   type="checkbox"
                                   name="tags[]"
                                   id="tag_{{ $tag->id }}"
                                   value="{{ $tag->id }}"
                                   @checked(in_array((int) $tag->id, $selectedTagIds ?? [], true))>
                              <label class="form-check-label" for="tag_{{ $tag->id }}">
                                   #{{ $label }}
                              </label>
                         </div>
                         @endforeach
                    </div>
                    @error('tags.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="body_editor" class="form-label">Body<span class="text-danger">*</span></label>

                    <div class="border rounded bg-white">
                         <div class="d-flex flex-wrap gap-1 p-2 border-bottom bg-light" id="editor_toolbar">
                              <button type="button" class="btn btn-sm btn-outline-secondary fw-bold" data-action="bold" title="Bold" onmousedown="event.preventDefault()">B</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary fst-italic" data-action="italic" title="Italic" onmousedown="event.preventDefault()">I</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary text-decoration-line-through" data-action="strike" title="Strikethrough" onmousedown="event.preventDefault()">S</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="link" title="Link" onmousedown="event.preventDefault()">Link</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="heading" title="Heading" onmousedown="event.preventDefault()">H</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="quote" title="Quote" onmousedown="event.preventDefault()">&ldquo;&rdquo;</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="ul" title="Bullet List" onmousedown="event.preventDefault()">&bull; List</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="ol" title="Numbered List" onmousedown="event.preventDefault()">1. List</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="undo" title="Undo" onmousedown="event.preventDefault()">&#8630;</button>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-action="redo" title="Redo" onmousedown="event.preventDefault()">&#8631;</button>
                         </div>

                         <div id="body_editor"
                              contenteditable="true"
                              class="p-3"
                              style="min-height: 200px; outline: none;">{!! old('input_body') !!}</div>
                    </div>

                    <input type="hidden"
                         name="input_body"
                         id="input_body"
                         value="{{ old('input_body') }}">
               </div>

               <div class="form-group mt-3 mb-3">
                    <button type="submit" class="btn btn-danger">Publish</button>
               </div>
          </form>
     </div>
</div>

<script>
     document.addEventListener('DOMContentLoaded', function() {
          const toolbar = document.getElementById('editor_toolbar');
          const editor = document.getElementById('body_editor');
          const hiddenInput = document.getElementById('input_body');
          if (!toolbar || !editor || !hiddenInput) return;

          const cleanEmptyFormattingTags = (root) => {
               root.querySelectorAll('b, strong, i, em, s, strike, del').forEach((el) => {
                    const hasMedia = el.querySelector('img, video, iframe, svg');
                    const text = el.textContent.replace(/\u00A0/g, '').trim();
                    if (!hasMedia && text === '') {
                         el.remove();
                    }
               });
          };

          const normalizeStrikethrough = (root) => {
               root.querySelectorAll('strike').forEach((el) => {
                    const s = document.createElement('s');
                    while (el.firstChild) {
                         s.appendChild(el.firstChild);
                    }
                    el.replaceWith(s);
               });

               root.querySelectorAll('[style*="line-through"]').forEach((el) => {
                    const s = document.createElement('s');
                    while (el.firstChild) {
                         s.appendChild(el.firstChild);
                    }
                    el.replaceWith(s);
               });
          };

          const updateToolbarState = () => {
               const boldBtn = toolbar.querySelector('[data-action="bold"]');
               const italicBtn = toolbar.querySelector('[data-action="italic"]');
               const strikeBtn = toolbar.querySelector('[data-action="strike"]');

               const setActive = (btn, active) => {
                    if (!btn) return;
                    btn.classList.toggle('active', active);
               };

               try {
                    setActive(boldBtn, document.queryCommandState('bold'));
                    setActive(italicBtn, document.queryCommandState('italic'));
                    setActive(strikeBtn, document.queryCommandState('strikeThrough'));
               } catch (e) {}
          };

          const syncToHidden = (forSubmit = false) => {
               if (forSubmit) {
                    normalizeStrikethrough(editor);
                    cleanEmptyFormattingTags(editor);
               }
               const plain = editor.textContent.replace(/\u00A0/g, ' ').trim();
               hiddenInput.value = plain === '' ? '' : editor.innerHTML;
               updateToolbarState();
          };

          syncToHidden(false);

          toolbar.querySelectorAll('button[data-action]').forEach((btn) => {
               btn.addEventListener('click', function() {
                    const action = this.dataset.action;
                    editor.focus();

                    if (action === 'bold') {
                         document.execCommand('bold', false, null);
                    } else if (action === 'italic') {
                         document.execCommand('italic', false, null);
                    } else if (action === 'strike') {
                         document.execCommand('strikeThrough', false, null);
                         normalizeStrikethrough(editor);
                    } else if (action === 'link') {
                         const url = prompt('Enter URL:');
                         if (url) {
                              document.execCommand('createLink', false, url.trim());
                         }
                    } else if (action === 'heading') {
                         document.execCommand('formatBlock', false, '<h2>');
                    } else if (action === 'quote') {
                         document.execCommand('formatBlock', false, '<blockquote>');
                    } else if (action === 'ul') {
                         document.execCommand('insertUnorderedList', false, null);
                    } else if (action === 'ol') {
                         document.execCommand('insertOrderedList', false, null);
                    } else if (action === 'undo') {
                         document.execCommand('undo', false, null);
                    } else if (action === 'redo') {
                         document.execCommand('redo', false, null);
                    }

                    syncToHidden(false);
               });
          });

          editor.addEventListener('input', () => syncToHidden(false));
          editor.addEventListener('keyup', () => syncToHidden(false));
          editor.addEventListener('mouseup', () => syncToHidden(false));
          document.addEventListener('selectionchange', () => {
               if (document.activeElement === editor) {
                    updateToolbarState();
               }
          });

          const form = hiddenInput.closest('form');
          if (form) {
               form.addEventListener('submit', function(e) {
                    syncToHidden(true);
                    if (!hiddenInput.value.trim()) {
                         e.preventDefault();
                         editor.focus();
                         alert('Please enter blog content.');
                    }
               });
          }
     });
</script>
@endsection