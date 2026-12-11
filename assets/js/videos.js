(() => {
  const client = window.kawishSupabase, grid = document.getElementById('videoGrid');
  if (!client || !grid) return;
  const esc = s => String(s || '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const modal=document.getElementById('videoPlayerModal'),frame=document.getElementById('videoPlayerFrame');
  const close=()=>{modal.hidden=true;frame.src='';document.body.classList.remove('video-modal-open');};
  document.getElementById('videoPlayerClose')?.addEventListener('click',close);
  modal?.addEventListener('click',e=>{if(e.target===modal)close();});
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!modal.hidden)close();});
  async function load(){
    const {data,error}=await client.from('portfolio_videos').select('id,title,youtube_video_id,thumbnail_url').eq('is_published',true).order('display_order').order('created_at',{ascending:false});
    if(error){grid.innerHTML='<p class="video-empty">Videos are temporarily unavailable. Please try again later.</p>';return;}
    if(!data.length){grid.innerHTML='<p class="video-empty">New videos will appear here soon.</p>';return;}
    grid.innerHTML=data.map(v=>'<button class="video-card" type="button" data-video-id="'+esc(v.youtube_video_id)+'" aria-label="Play '+esc(v.title)+'"><span class="video-thumb"><img src="'+esc(v.thumbnail_url)+'" alt="" loading="lazy"><span class="video-play" aria-hidden="true">▶</span></span><span class="video-card-title">'+esc(v.title)+'</span><span class="video-card-caption">Watch on this website</span></button>').join('');
    grid.querySelectorAll('.video-card').forEach(card=>card.addEventListener('click',()=>{frame.src='https://www.youtube-nocookie.com/embed/'+encodeURIComponent(card.dataset.videoId)+'?autoplay=1&rel=0&playsinline=1&modestbranding=1';modal.hidden=false;document.body.classList.add('video-modal-open');document.getElementById('videoPlayerClose')?.focus();}));
  }
  load();
})();