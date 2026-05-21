@props([
    'name'  => 'image',
    'label' => 'Image',
    'error' => '',
])

{{--
    Usage:
    <x-form-image-cropper name="avatar" label="Foto Profil" :error="$errors->first('avatar')"/>

    Di controller:
    if ($request->hasFile('avatar')) {
        $croppedBase64 = $request->input('avatar');  // data:image/jpeg;base64,...
        // decode dan simpan:
        $data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $croppedBase64));
        Storage::put('avatars/' . uniqid() . '.jpg', $data);
    }
--}}

@php $uid = 'imgcrop-' . uniqid(); @endphp

@once
@push('styles')
<style>
.imgcrop-wrapper { display: grid; gap: 6px; width: 100%; max-width: 500px; }
.imgcrop-label   { font-weight: 600; font-size: .875rem; text-transform: capitalize; color: var(--text-color,#212529); }
.imgcrop-error   { color: var(--danger-color,#dc2626); font-size: .75rem; font-style: italic; }

.imgcrop-dropzone {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 4px; border: 2px dashed var(--border-color,#dee2e6); border-radius: 6px;
    padding: 32px 16px; cursor: pointer; transition: border-color .15s;
}
.imgcrop-dropzone:hover { border-color: var(--primary-color,#4f46e5); }
.imgcrop-dropzone-icon { font-size: 1.5rem; }
.imgcrop-dropzone-text { font-size: .875rem; font-weight: 600; color: var(--text-color,#212529); }
.imgcrop-dropzone-hint { font-size: .75rem; color: var(--link-color,#6b7280); font-style: italic; }

.imgcrop-preview-row { display: flex; align-items: center; gap: 12px; }
.imgcrop-preview-img { max-width: 120px; max-height: 120px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color,#dee2e6); }
.imgcrop-reset-btn { font-size: .8rem; color: var(--danger-color,#dc2626); text-decoration: underline; cursor: pointer; background: none; border: none; padding: 0; }

.imgcrop-aspect-row { display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 6px; }
.imgcrop-aspect-btn {
    padding: 2px 10px; border-radius: 4px; border: 1px solid var(--border-color,#dee2e6);
    font-size: .75rem; cursor: pointer; background: transparent;
    color: var(--text-color,#212529); transition: background .15s, color .15s, border-color .15s;
}
.imgcrop-aspect-btn.active,
.imgcrop-aspect-btn:hover { background: var(--primary-color,#4f46e5); color: #fff; border-color: var(--primary-color,#4f46e5); }

.imgcrop-canvas-area {
    position: relative; overflow: hidden; border-radius: 6px;
    background: #000; user-select: none; line-height: 0;
}
.imgcrop-source { display: block; max-height: 300px; width: 100%; object-fit: contain; opacity: .5; }

.imgcrop-overlay {
    position: absolute;
    border: 2px solid #fff;
    box-shadow: 0 0 0 9999px rgba(0,0,0,.45);
    cursor: move; box-sizing: border-box;
}
.imgcrop-grid {
    position: absolute; background: rgba(255,255,255,.3); pointer-events: none;
}
.imgcrop-handle {
    position: absolute; width: 10px; height: 10px;
    background: #fff; border: 2px solid rgba(0,0,0,.35);
    border-radius: 2px; box-sizing: border-box;
}
.imgcrop-handle[data-h="nw"]{ top:-5px;  left:-5px;              cursor:nw-resize }
.imgcrop-handle[data-h="n"] { top:-5px;  left:calc(50% - 5px);   cursor:n-resize  }
.imgcrop-handle[data-h="ne"]{ top:-5px;  right:-5px;              cursor:ne-resize }
.imgcrop-handle[data-h="e"] { top:calc(50% - 5px); right:-5px;   cursor:e-resize  }
.imgcrop-handle[data-h="se"]{ bottom:-5px; right:-5px;            cursor:se-resize }
.imgcrop-handle[data-h="s"] { bottom:-5px; left:calc(50% - 5px); cursor:s-resize  }
.imgcrop-handle[data-h="sw"]{ bottom:-5px; left:-5px;             cursor:sw-resize }
.imgcrop-handle[data-h="w"] { top:calc(50% - 5px); left:-5px;    cursor:w-resize  }

.imgcrop-action-row { display: flex; gap: 8px; margin-top: 6px; }
.imgcrop-confirm-btn {
    flex: 1; padding: 8px; border: none; border-radius: 6px;
    background: var(--primary-color,#4f46e5); color: #fff;
    cursor: pointer; font-size: .875rem; font-weight: 600;
    transition: opacity .15s;
}
.imgcrop-confirm-btn:hover { opacity: .85; }
.imgcrop-cancel-btn {
    flex: 1; padding: 8px; border: 1px solid var(--border-color,#dee2e6);
    border-radius: 6px; background: transparent;
    color: var(--text-color,#212529); cursor: pointer; font-size: .875rem;
    transition: background .15s;
}
.imgcrop-cancel-btn:hover { background: var(--sidebar-color,#f5f6ff); }
</style>
@endpush
@endonce

<div class="imgcrop-wrapper" id="{{ $uid }}-wrapper">
    <span class="imgcrop-label">{{ $label }}</span>

    {{-- Hidden inputs: file untuk POST biasa, base64 untuk hasil crop --}}
    <input type="hidden" name="{{ $name }}" id="{{ $uid }}-hidden">

    {{-- Dropzone --}}
    <label class="imgcrop-dropzone" id="{{ $uid }}-dropzone">
        <span class="imgcrop-dropzone-icon">⬆</span>
        <span class="imgcrop-dropzone-text">Klik untuk pilih foto</span>
        <span class="imgcrop-dropzone-hint">JPG, PNG, WEBP</span>
        <input type="file" accept="image/*" style="display:none" id="{{ $uid }}-file">
    </label>

    {{-- Crop UI --}}
    <div style="display:none" id="{{ $uid }}-cropui">
        <div class="imgcrop-aspect-row" id="{{ $uid }}-aspects">
            <button class="imgcrop-aspect-btn active" data-ratio=""       type="button">⊞ Free</button>
            <button class="imgcrop-aspect-btn"        data-ratio="1"      type="button">□ Square</button>
            <button class="imgcrop-aspect-btn"        data-ratio="1.7778" type="button">▬ 16:9</button>
            <button class="imgcrop-aspect-btn"        data-ratio="0.5625" type="button">▮ 9:16</button>
            <button class="imgcrop-aspect-btn"        data-ratio="1.3333" type="button">⬜ 4:3</button>
        </div>
        <div class="imgcrop-canvas-area">
            <img id="{{ $uid }}-srcimg" class="imgcrop-source" draggable="false">
            <div class="imgcrop-overlay" id="{{ $uid }}-overlay">
                <div class="imgcrop-handle" data-h="nw"></div>
                <div class="imgcrop-handle" data-h="n"></div>
                <div class="imgcrop-handle" data-h="ne"></div>
                <div class="imgcrop-handle" data-h="e"></div>
                <div class="imgcrop-handle" data-h="se"></div>
                <div class="imgcrop-handle" data-h="s"></div>
                <div class="imgcrop-handle" data-h="sw"></div>
                <div class="imgcrop-handle" data-h="w"></div>
                <div class="imgcrop-grid" style="top:33.33%;left:0;width:100%;height:1px"></div>
                <div class="imgcrop-grid" style="top:66.66%;left:0;width:100%;height:1px"></div>
                <div class="imgcrop-grid" style="left:33.33%;top:0;height:100%;width:1px"></div>
                <div class="imgcrop-grid" style="left:66.66%;top:0;height:100%;width:1px"></div>
            </div>
        </div>
        <div class="imgcrop-action-row">
            <button class="imgcrop-confirm-btn" type="button" id="{{ $uid }}-confirm">✓ Konfirmasi</button>
            <button class="imgcrop-cancel-btn"  type="button" id="{{ $uid }}-cancel">✕ Batal</button>
        </div>
    </div>

    {{-- Preview setelah crop --}}
    <div style="display:none" id="{{ $uid }}-preview">
        <div class="imgcrop-preview-row">
            <img class="imgcrop-preview-img" id="{{ $uid }}-previewimg" src="" alt="preview">
            <button class="imgcrop-reset-btn" type="button" id="{{ $uid }}-reset">↺ Ganti foto</button>
        </div>
    </div>

    @if($error)
        <p class="imgcrop-error">{{ $error }}</p>
    @endif
</div>

@push('scripts')
<script>
(function(){
    var uid       = '{{ $uid }}';
    var fileInput = document.getElementById(uid+'-file');
    var dropzone  = document.getElementById(uid+'-dropzone');
    var cropui    = document.getElementById(uid+'-cropui');
    var preview   = document.getElementById(uid+'-preview');
    var srcImg    = document.getElementById(uid+'-srcimg');
    var overlay   = document.getElementById(uid+'-overlay');
    var hidden    = document.getElementById(uid+'-hidden');
    var prevImg   = document.getElementById(uid+'-previewimg');
    var aspects   = document.getElementById(uid+'-aspects');

    var crop    = { x:0, y:0, w:0, h:0 };
    var ratio   = null;

    function show(el){ el.style.display=''; }
    function hide(el){ el.style.display='none'; }

    function applyOverlay(){
        overlay.style.left   = crop.x+'px';
        overlay.style.top    = crop.y+'px';
        overlay.style.width  = crop.w+'px';
        overlay.style.height = crop.h+'px';
    }

    function initCrop(r){
        var iw = srcImg.clientWidth, ih = srcImg.clientHeight;
        if (!r) { crop={x:iw*.1,y:ih*.1,w:iw*.8,h:ih*.8}; }
        else {
            var cw=iw*.8, ch=cw/r;
            if(ch>ih*.8){ch=ih*.8;cw=ch*r;}
            crop={x:(iw-cw)/2,y:(ih-ch)/2,w:cw,h:ch};
        }
        applyOverlay();
    }

    aspects.querySelectorAll('.imgcrop-aspect-btn').forEach(function(btn){
        btn.addEventListener('click', function(){
            aspects.querySelectorAll('.imgcrop-aspect-btn').forEach(function(b){b.classList.remove('active');});
            this.classList.add('active');
            ratio = this.dataset.ratio ? parseFloat(this.dataset.ratio) : null;
            initCrop(ratio);
        });
    });

    fileInput.addEventListener('change', function(){
        var file = this.files[0]; if(!file) return;
        var reader = new FileReader();
        reader.onload = function(e){
            srcImg.onload = function(){ initCrop(ratio); };
            srcImg.src = e.target.result;
            hide(dropzone); hide(preview);
            show(cropui);
        };
        reader.readAsDataURL(file);
    });

    /* Drag to move */
    var dragState = null;
    overlay.addEventListener('mousedown', function(e){
        if(e.target!==overlay && !e.target.classList.contains('imgcrop-grid')) return;
        e.preventDefault();
        dragState={mx:e.clientX,my:e.clientY,cx:crop.x,cy:crop.y};
        window.addEventListener('mousemove',onDrag);
        window.addEventListener('mouseup',stopDrag);
    });
    function onDrag(e){
        if(!dragState) return;
        var dx=e.clientX-dragState.mx, dy=e.clientY-dragState.my;
        crop.x=Math.min(Math.max(dragState.cx+dx,0),srcImg.clientWidth-crop.w);
        crop.y=Math.min(Math.max(dragState.cy+dy,0),srcImg.clientHeight-crop.h);
        applyOverlay();
    }
    function stopDrag(){ dragState=null; window.removeEventListener('mousemove',onDrag); window.removeEventListener('mouseup',stopDrag); }

    /* Resize handles */
    var resizeState = null;
    overlay.querySelectorAll('.imgcrop-handle').forEach(function(h){
        h.addEventListener('mousedown', function(e){
            e.preventDefault(); e.stopPropagation();
            resizeState={h:this.dataset.h,mx:e.clientX,my:e.clientY,c:{...crop}};
            window.addEventListener('mousemove',onResize);
            window.addEventListener('mouseup',stopResize);
        });
    });
    function onResize(e){
        if(!resizeState) return;
        var rs=resizeState,dx=e.clientX-rs.mx,dy=e.clientY-rs.my,MIN=30;
        var x=rs.c.x,y=rs.c.y,w=rs.c.w,h=rs.c.h;
        if(rs.h.includes('e')) w=Math.max(MIN,rs.c.w+dx);
        if(rs.h.includes('s')) h=Math.max(MIN,rs.c.h+dy);
        if(rs.h.includes('w')){ w=Math.max(MIN,rs.c.w-dx); x=rs.c.x+rs.c.w-w; }
        if(rs.h.includes('n')){ h=Math.max(MIN,rs.c.h-dy); y=rs.c.y+rs.c.h-h; }
        if(ratio){
            if(rs.h.includes('e')||rs.h.includes('w')) h=w/ratio;
            else w=h*ratio;
        }
        var iw=srcImg.clientWidth,ih=srcImg.clientHeight;
        x=Math.max(0,Math.min(x,iw-MIN));
        y=Math.max(0,Math.min(y,ih-MIN));
        w=Math.min(w,iw-x);
        h=Math.min(h,ih-y);
        crop={x:x,y:y,w:w,h:h};
        applyOverlay();
    }
    function stopResize(){ resizeState=null; window.removeEventListener('mousemove',onResize); window.removeEventListener('mouseup',stopResize); }

    /* Confirm crop → canvas → base64 → hidden input */
    document.getElementById(uid+'-confirm').addEventListener('click', function(){
        var scaleX=srcImg.naturalWidth/srcImg.clientWidth;
        var scaleY=srcImg.naturalHeight/srcImg.clientHeight;
        var canvas=document.createElement('canvas');
        canvas.width=crop.w*scaleX; canvas.height=crop.h*scaleY;
        canvas.getContext('2d').drawImage(srcImg,crop.x*scaleX,crop.y*scaleY,crop.w*scaleX,crop.h*scaleY,0,0,canvas.width,canvas.height);
        var b64=canvas.toDataURL('image/jpeg',0.9);
        hidden.value=b64;
        prevImg.src=b64;
        hide(cropui); hide(dropzone);
        show(preview);
    });

    /* Cancel crop */
    document.getElementById(uid+'-cancel').addEventListener('click', function(){
        hide(cropui); show(dropzone);
        srcImg.src=''; hidden.value=''; fileInput.value='';
    });

    /* Reset to upload new */
    document.getElementById(uid+'-reset').addEventListener('click', function(){
        hide(preview); show(dropzone);
        srcImg.src=''; hidden.value=''; fileInput.value='';
    });
})();
</script>
@endpush
