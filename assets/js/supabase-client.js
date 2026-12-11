// Public browser configuration only. Never place a Supabase secret/service-role key here.
(() => {
  const cfg = { url: "https://qznevktcjksxjgahafro.supabase.co", key: "sb_publishable_cYKb9Lt1ujq6D2TuyN1ikQ_1cdsz_Hi" };
  if (window.supabase?.createClient) {
    window.kawishSupabase = window.supabase.createClient(cfg.url, cfg.key, {
      auth: { persistSession: true, autoRefreshToken: true, detectSessionInUrl: true }
    });
  }
})();