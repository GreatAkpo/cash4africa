function toggleSidebar(){document.querySelector('.sidebar')?.classList.toggle('open')}
function openModal(id){document.getElementById(id)?.classList.add('show')}
function closeModal(id){document.getElementById(id)?.classList.remove('show')}
function toast(title,msg='Prototype action completed successfully.'){
  document.querySelector('.toast')?.remove();
  const el=document.createElement('div');el.className='toast';el.innerHTML=`<b>${title}</b><small>${msg}</small>`;document.body.appendChild(el);setTimeout(()=>el.remove(),3600)
}
function prototypeNotice(msg='This action is simulated in the clickable prototype.'){toast('Cash4Africa prototype',msg)}
function togglePassword(){const p=document.getElementById('password');if(!p)return;p.type=p.type==='password'?'text':'password';event.target.textContent=p.type==='password'?'Show':'Hide'}
function calcFx(){const a=parseFloat(document.getElementById('fxAmount')?.value||0),s=document.getElementById('fxCurrency'),r=parseFloat(s?.options[s.selectedIndex]?.dataset.rate||0),fee=a*.0125,result=(a* r)*(1-.0125);const e=document.getElementById('fxResult');if(e)e.textContent=result.toLocaleString(undefined,{maximumFractionDigits:2});const f=document.getElementById('fxFee');if(f)f.textContent=fee.toLocaleString(undefined,{maximumFractionDigits:2})}
function simulateAuthorization(){closeModal('checkoutModal');toast('Payment authorized','Funds moved to pending/hold. A signed provider callback would update the final state.')}
function simulateSend(){closeModal('sendModal');toast('Transfer submitted','Recipient, limits, compliance, fraud and available balance checks passed in this simulation.')}
function copyText(text){navigator.clipboard?.writeText(text);toast('Copied','Wallet/payment details copied to clipboard.')}
function filterTable(inputId,tableId){const q=(document.getElementById(inputId)?.value||'').toLowerCase();document.querySelectorAll(`#${tableId} tbody tr`).forEach(tr=>tr.style.display=tr.innerText.toLowerCase().includes(q)?'':'none')}
function showReceipt(ref='C4A-TXN-20260825-8831'){const el=document.getElementById('receiptRef');if(el)el.textContent=ref;openModal('receiptModal')}
function confirmAction(title,msg){toast(title,msg)}
document.addEventListener('click',e=>{if(e.target.classList.contains('modal'))e.target.classList.remove('show')})
