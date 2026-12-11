(() => {
 const db=window.kawishSupabase;
 const $=id=>document.getElementById(id);
 if(!db){$('checking').textContent='Secure service could not load. Please refresh this page.';return;}
 let recoveryReady=false;
 function showForm(){recoveryReady=true;$('checking').hidden=true;$('resetForm').hidden=false;$('notice').textContent='Your reset link is verified. Choose a new password.';}
 function showError(message){$('checking').textContent=message;$('resetForm').hidden=true;}
 const hash=new URLSearchParams(location.hash.replace(/^#/,''));
 const query=new URLSearchParams(location.search);
 const linkError=hash.get('error_description')||query.get('error_description');
 if(linkError){showError(decodeURIComponent(linkError.replace(/\+/g,' ')));return;}
 db.auth.onAuthStateChange((event,session)=>{
   if(event==='PASSWORD_RECOVERY'&&session){showForm();}
 });
 db.auth.getSession().then(({data,error})=>{
   if(error){showError(error.message);return;}
   if(data.session&&(hash.get('type')==='recovery'||query.get('type')==='recovery')){showForm();return;}
   if(!recoveryReady)showError('This password reset link is missing, expired, or already used. Return to Admin Login and request a new reset email.');
 });
 $('resetForm').addEventListener('submit',async e=>{
   e.preventDefault();
   const password=$('newPassword').value,confirm=$('confirmPassword').value,button=$('saveButton');
   if(password.length<8){$('notice').textContent='Password must contain at least 8 characters.';return;}
   if(password!==confirm){$('notice').textContent='The passwords do not match. Please enter them again.';return;}
   if(!recoveryReady){$('notice').textContent='Please open a fresh password reset link from your email.';return;}
   button.disabled=true;$('notice').textContent='Saving your new password…';
   try{
     const {error}=await db.auth.updateUser({password});
     if(error)throw error;
     $('resetForm').reset();$('resetForm').hidden=true;
     $('notice').textContent='Your new password has been saved successfully. You can now sign in using your email and new password.';
     await db.auth.signOut();
     $('loginLink').hidden=false;
   }catch(err){$('notice').textContent=err.message||'Unable to save password. Request a new reset link and try again.';}
   finally{button.disabled=false;}
 });
})();