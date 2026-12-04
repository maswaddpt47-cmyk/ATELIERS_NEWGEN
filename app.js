// ── App Frontend (conseillers) v10.0 ─────────────────────────
var VIEW_META_F = {
  saisie:     {ico:'✏️',  label:'Nouveau',      group:'Action'},
  historique: {ico:'📋',  label:'Historique',   group:'Voir'},
  dashboard:  {ico:'📊',  label:'Dashboard',    group:'Voir'},
  bilans:     {ico:'📝',  label:'Mes bilans',   group:'Voir'},
  agenda:     {ico:'🗓️', label:'Agenda',        group:'Voir'},
  planning:   {ico:'🧑‍🤝‍🧑', label:'Planning',      group:'Voir'},
  calendrier: {ico:'📅',  label:'Calendrier',   group:'Voir'},
  carte:      {ico:'🗺️', label:'Carte',        group:'Voir'},
  roadmap:    {ico:'🛣️', label:'Roadmap',      group:'Voir'},
  gestion_ordi:{ico:'🖥️', label:'Gestion ordi', group:'Voir'},
  bingo:      {ico:'🎯',  label:'Bingo',        group:'Stats'},
  nouveautes: {ico:'🆕',  label:'Nouveautés',   group:'Info'},
  signaler:   {ico:'💬',  label:'Contribuer',     group:'Info'},
};


// Indice de la barre du bas (06/10/2026) : « nav-suite » tant que des onglets
// restent cachés à droite ; le chevron disparaît en bout de barre.
function majIndiceNav(el){
  if(!el||!el.parentNode)return;
  el.parentNode.classList.toggle('nav-suite',el.scrollWidth-el.clientWidth-el.scrollLeft>4);
}

function MaintenanceScreen({msg}){
  return CE('div',{style:{display:'flex',flexDirection:'column',alignItems:'center',justifyContent:'center',minHeight:'100vh',background:'var(--bg)',fontFamily:"'Segoe UI',sans-serif",textAlign:'center',gap:12}},
    CE('div',{style:{background:'var(--surface)',borderRadius:14,padding:'40px 48px',boxShadow:'var(--shadow-panel)',maxWidth:420,width:'90%'}},
      CE('div',{style:{fontSize:52,marginBottom:12}},'🔧'),
      CE('div',{style:{fontSize:22,fontWeight:800,color:'var(--info)',marginBottom:8}},'Maintenance en cours'),
      CE('div',{style:{fontSize:13,color:'var(--text-2)',lineHeight:1.6,marginBottom:20}},msg||"L'application est temporairement indisponible. Merci de votre patience."),
      CE('div',{style:{display:'inline-block',background:'#fef9c3',color:'#92400e',fontSize:12,fontWeight:700,padding:'4px 14px',borderRadius:20,border:'1px solid #fcd34d'}},'⏳ Mise à jour en cours'),
      CE('div',{style:{fontSize:12,color:'var(--text-3)',marginTop:16}},'Contactez l\'administrateur pour plus d\'infos.')
    )
  );
}

// ── VueAccueilStatic — dropdown CONUM fixe (landing, post-authentification) ─
function VueAccueilStatic({onChoix,conseillers}){
  const CONUM_STATIC = conseillers&&conseillers.length?conseillers:[...CONSEILLERS_DEFAULT];
  const[choix,setChoix]=React.useState('');
  return CE('div',{className:'accueil-wrap'},
    CE('div',{className:'accueil-card'},
      CE('div',{className:'accueil-logo'},'🖥️'),
      CE('div',{className:'accueil-title'},'Ateliers Inclusion Numérique — '+NOM_APPLI),
      CE('div',{className:'accueil-sub'},'Conseil Départemental du Lot-et-Garonne'),
      CE('label',{className:'accueil-label'},'Qui êtes-vous ?'),
      CE('select',{className:'accueil-select',value:choix,onChange:e=>setChoix(e.target.value)},
        CE('option',{value:''},'— Sélectionner votre nom —'),
        CONUM_STATIC.map(c=>CE('option',{key:c,value:c},c))
      ),
      CE('button',{className:'accueil-btn',disabled:!choix,onClick:()=>onChoix(choix)},'📋 Accéder à mes ateliers'),
      CE('button',{className:'accueil-skip',onClick:()=>onChoix(null)},'Voir tous les ateliers')
    )
  );
}


// ── Annonce de la nouvelle version (bascule vers Alwaysdata) ──────────────
// Affichée sur l'écran de connexion jusqu'à ce que le conseiller clique
// « Compris » (mémorisé sur ce poste). Non bloquante : on peut se connecter
// sans la fermer. À retirer quelques semaines après la bascule.
function AnnonceNouvelleVersion(){
  const CLE=lsKey('annonce_alwaysdata_vue');
  const[vue,setVue]=React.useState(()=>{ try{ return localStorage.getItem(CLE)==='1'; }catch(_){ return false; } });
  if(vue) return null;
  const fermer=()=>{ try{ localStorage.setItem(CLE,'1'); }catch(_){} setVue(true); };
  return CE('div',{role:'status',style:{background:'#eff6ff',border:'1px solid #93c5fd',borderRadius:10,padding:'12px 14px',margin:'0 0 14px',fontSize:13,lineHeight:1.45,color:'#1e3a8a',textAlign:'left'}},
    CE('div',{style:{fontWeight:800,fontSize:14,marginBottom:6}},'🚀 Nouvelle version de l\u2019application'),
    CE('div',null,'Les ateliers sont désormais enregistrés sur un nouveau serveur : ',CE('strong',null,'plus rapide et sans échecs d\u2019enregistrement'),'.'),
    CE('ul',{style:{margin:'6px 0 8px',paddingLeft:18}},
      CE('li',null,'Même adresse, mêmes écrans, mêmes ateliers.'),
      CE('li',null,'Connectez-vous comme d\u2019habitude, avec ',CE('strong',null,'votre mot de passe habituel'),'.'),
      CE('li',null,'Mot de passe oublié ? Un lien « Mot de passe oublié ? » est maintenant disponible sous le bouton de connexion.')),
    CE('button',{type:'button',onClick:fermer,style:{background:'#1e3a8a',color:'#fff',border:'none',borderRadius:6,padding:'6px 14px',fontWeight:700,fontSize:12,cursor:'pointer'}},'Compris')
  );
}

// ── VueLoginIndex — gate mot de passe par conum (identification, avant l'accueil) ─
function VueLoginIndex({conseillers,onSuccess}){
  const MAX_FAILS=3, LOCK_MS=5*60*1000;
  const base=conseillers&&conseillers.length?conseillers:CONSEILLERS_DEFAULT;

  // Aucun nom présélectionné (demande de l'utilisateur, 25/09/2026) : on se
  // connectait parfois sous le nom proposé sans y prêter attention.
  const[conseiller,setConseiller]=React.useState('');
  const[pwd,setPwd]=React.useState('');
  const[show,setShow]=React.useState(false);
  const[err,setErr]=React.useState('');
  const[loading,setLoading]=React.useState(false);
  const[failCount,setFailCount]=React.useState(0);
  const[lockUntil,setLockUntil]=React.useState(0);
  const[countdown,setCountdown]=React.useState(0);

  // Mot de passe par défaut détecté à la connexion → changement obligatoire
  // avant d'entrer, tant que pendingRes n'est pas encore transmis à onSuccess.
  const[mustChangePwd,setMustChangePwd]=React.useState(false);
  const[pendingRes,setPendingRes]=React.useState(null);
  const[newPwd,setNewPwd]=React.useState('');
  const[newPwd2,setNewPwd2]=React.useState('');
  const[newPwdErr,setNewPwdErr]=React.useState('');
  const[changingPwd,setChangingPwd]=React.useState(false);
  const[showNewPwd,setShowNewPwd]=React.useState(false);

  React.useEffect(()=>{ if(base.length) setConseiller(c=>base.includes(c)?c:''); },[base.join(',')]);

  React.useEffect(()=>{
    if(!lockUntil||lockUntil<=Date.now())return;
    const tick=()=>{
      const left=lockUntil-Date.now();
      if(left<=0){setCountdown(0);setLockUntil(0);setFailCount(0);}
      else setCountdown(Math.ceil(left/1000));
    };
    tick();
    const id=setInterval(tick,1000);
    return()=>clearInterval(id);
  },[lockUntil]);

  const isLocked=lockUntil>Date.now()||countdown>0;

  async function handleSubmit(){
    if(!conseiller){setErr('Choisissez votre nom dans la liste.');return;}
    if(!pwd.trim()||isLocked)return;
    setLoading(true);setErr('');
    try{
      const res=await apiFetch('checkPassword',{conseiller,password:pwd,userAgent:navigator.userAgent,source:'index.html'});
      if(res.ok){
        setFailCount(0);setLockUntil(0);
        if(res.doit_changer){   // posé par le serveur (provisoire, mot de passe hors règle : AG-060)
          setPendingRes(res);
          setMustChangePwd(true);
        }else{
          onSuccess(conseiller,res);
        }
      }else{
        const nf=failCount+1;
        setFailCount(nf);
        const raison=res.error||'Mot de passe incorrect';
        if(nf>=MAX_FAILS){
          setLockUntil(Date.now()+LOCK_MS);
          setErr('🔒 Trop de tentatives — accès bloqué 5 minutes.');
        }else{
          setErr(`${raison} (${nf}/${MAX_FAILS} tentative${nf>1?'s':''})`);
        }
      }
    }catch(e){setErr('Erreur réseau : '+e.message);}
    finally{setLoading(false);}
  }

  async function handleChangePwd(){
    if(!pwdPolicyOk(newPwd)){setNewPwdErr('❌ Règle du mot de passe non respectée.');return;}
    if(newPwd!==newPwd2){setNewPwdErr('Les mots de passe ne correspondent pas');return;}
    setChangingPwd(true);setNewPwdErr('');
    try{
      // currentPwd : le mot de passe saisi à la connexion, exigé par l'API pour
      // tout changement hors mot de passe provisoire (AG-023, 06/10/2026).
      const res2=await apiFetch('selfSetPassword',{password:newPwd,currentPwd:pwd,token:pendingRes.token});
      if(res2&&res2.ok){
        onSuccess(conseiller,pendingRes);
      }else{
        const msg=(res2&&res2.error)||'Erreur';
        if(/token/i.test(msg)){
          // Le token obtenu à la connexion n'est plus valide (session expirée
          // entre-temps) — impossible de continuer avec ce token, on renvoie
          // vers l'écran de connexion plutôt que de laisser réessayer dans le
          // vide avec un token mort.
          setMustChangePwd(false);setPendingRes(null);setPwd('');setNewPwd('');setNewPwd2('');
          setErr('Session expirée pendant le changement de mot de passe — merci de vous reconnecter.');
        }else{
          setNewPwdErr(msg);
        }
      }
    }catch(e){setNewPwdErr('Erreur réseau : '+e.message);}
    finally{setChangingPwd(false);}
  }

  const mins=Math.floor(countdown/60), secs=String(countdown%60).padStart(2,'0');

  return CE('div',{className:'accueil-wrap'},
    CE('div',{className:'accueil-card'},
      CE('div',{className:'accueil-logo'},'🖥️'),
      CE('div',{className:'accueil-title'},'Ateliers Inclusion Numérique — '+NOM_APPLI),
      CE('div',{className:'accueil-sub'},'Conseil Départemental du Lot-et-Garonne'),
      isLocked
        ? CE('div',{style:{textAlign:'center',padding:'28px 0'}},
            CE('div',{style:{fontSize:44,marginBottom:10}},'🔒'),
            CE('div',{style:{fontSize:15,fontWeight:700,color:'#c53030',marginBottom:6}},'Accès temporairement bloqué'),
            CE('div',{style:{fontSize:28,fontWeight:800,color:'#1a202c',fontVariantNumeric:'tabular-nums'}},mins+'m'+secs+'s'),
            CE('div',{style:{fontSize:12,color:'#9ca3af',marginTop:4}},'Trop de tentatives incorrectes')
          )
        : loading
        ? CE(AttenteGAS,{titre:'Connexion en cours…'})
        : mustChangePwd&&changingPwd
        ? CE(AttenteGAS,{titre:'Enregistrement du nouveau mot de passe…'})
        : mustChangePwd
        ? CE(React.Fragment,null,
            CE('div',{style:{textAlign:'center',fontSize:32,marginBottom:8}},'🔑'),
            CE('div',{style:{fontSize:14,fontWeight:700,color:'#1a202c',textAlign:'center',marginBottom:4}},'Mot de passe par défaut détecté'),
            CE('div',{style:{fontSize:12,color:'#718096',textAlign:'center',marginBottom:4}},'Choisissez un nouveau mot de passe personnel pour continuer.'),
            CE('div',{style:{fontSize:11,color:'#a0aec0',textAlign:'center',marginBottom:12}},'12 caractères min. avec majuscule, minuscule, chiffre et caractère spécial.'),
            // Gestionnaire de mots de passe (MD-LIB règle 69, demande du 13/11/2026) : vrai formulaire, identifiant caché = nom choisi, champ nommé, bouton submit.
            CE('form',{autoComplete:'on',action:'#',onSubmit:e=>{e.preventDefault();handleChangePwd();}},
            CE('input',{type:'text',name:'username',autoComplete:'username',value:conseiller,readOnly:true,tabIndex:-1,'aria-hidden':'true',style:{position:'absolute',left:'-9999px'}}),
            CE('div',{style:{position:'relative',margin:'0 0 10px'}},
              CE('input',{
                type:showNewPwd?'text':'password',name:'new-password',id:'mdp-nouveau-index',autoComplete:'new-password',placeholder:'Nouveau mot de passe',value:newPwd,
                onChange:e=>setNewPwd(e.target.value),
                style:{width:'100%',padding:'10px 40px 10px 14px',border:'1px solid var(--border)',borderRadius:8,fontSize:14,outline:'none',boxSizing:'border-box',background:'var(--surface)',color:'var(--text)'}
              }),
              CE('button',{type:'button','aria-label':'Afficher ou masquer le mot de passe',onClick:()=>setShowNewPwd(s=>!s),style:{position:'absolute',right:10,top:'50%',transform:'translateY(-50%)',background:'none',border:'none',cursor:'pointer',fontSize:16,color:'#718096',padding:0}},showNewPwd?'🙈':'👁️')
            ),
            CE('div',{style:{position:'relative',margin:'0 0 10px'}},
              CE('input',{
                type:showNewPwd?'text':'password',name:'new-password-confirm',id:'mdp-confirmer-index',autoComplete:'new-password',placeholder:'Confirmer',value:newPwd2,
                onChange:e=>setNewPwd2(e.target.value),
                style:{width:'100%',padding:'10px 40px 10px 14px',border:'1px solid var(--border)',borderRadius:8,fontSize:14,outline:'none',boxSizing:'border-box',background:'var(--surface)',color:'var(--text)'}
              }),
              CE('button',{type:'button','aria-label':'Afficher ou masquer le mot de passe',onClick:()=>setShowNewPwd(s=>!s),style:{position:'absolute',right:10,top:'50%',transform:'translateY(-50%)',background:'none',border:'none',cursor:'pointer',fontSize:16,color:'#718096',padding:0}},showNewPwd?'🙈':'👁️')
            ),
            newPwdErr&&CE('p',{style:{color:'#c53030',fontSize:13,marginBottom:8}},newPwdErr),
            CE('button',{type:'submit',className:'accueil-btn',disabled:changingPwd||!newPwd||!newPwd2},changingPwd?'Enregistrement…':'✅ Valider et continuer'))
          )
        : CE(React.Fragment,null,
            CE(AnnonceNouvelleVersion),
            // Gestionnaire de mots de passe (MD-LIB règle 69, demande du 13/11/2026) : vrai formulaire, identifiant caché = nom choisi, champ nommé, bouton submit.
            CE('form',{autoComplete:'on',action:'#',onSubmit:e=>{e.preventDefault();handleSubmit();}},
            CE('input',{type:'text',name:'username',autoComplete:'username',value:conseiller,readOnly:true,tabIndex:-1,'aria-hidden':'true',style:{position:'absolute',left:'-9999px'}}),
            CE('label',{className:'accueil-label'},'Qui êtes-vous ?'),
            CE('select',{className:'accueil-select',value:conseiller,onChange:e=>setConseiller(e.target.value)},
              CE('option',{value:''},'— Choisir votre nom —'),
              base.map(c=>CE('option',{key:c,value:c},c))
            ),
            CE('div',{style:{position:'relative',margin:'10px 0'}},
              CE('input',{
                type:show?'text':'password',name:'password',id:'mdp-connexion-index',autoComplete:'current-password',placeholder:'Mot de passe',value:pwd,
                onChange:e=>setPwd(e.target.value),
                style:{width:'100%',padding:'10px 40px 10px 14px',border:'1px solid var(--border)',borderRadius:8,fontSize:14,outline:'none',boxSizing:'border-box',background:'var(--surface)',color:'var(--text)'}
              }),
              CE('button',{type:'button','aria-label':'Afficher ou masquer le mot de passe',onClick:()=>setShow(s=>!s),style:{position:'absolute',right:10,top:'50%',transform:'translateY(-50%)',background:'none',border:'none',cursor:'pointer',fontSize:16,color:'#718096',padding:0}},show?'🙈':'👁️')
            ),
            err&&CE('p',{style:{color:'#c53030',fontSize:13,marginBottom:8}},err),
            CE('button',{type:'submit',className:'accueil-btn',disabled:loading||!conseiller||!pwd.trim()},loading?'Vérification…':'🔓 Connexion')),
            CE(LienMotDePasseOublie,{conseiller}),
            CE(MentionVersion)
          )
    )
  );
}

function nomCollegueDemo(collegue){
  return collegue.prenom+' '+collegue.nom;
}

function donneesSuiviColleguesDemo(){
  const annee=todayLocal().slice(0,4);
  return {
    ateliers:[
      {id:'atelier-demo-1', titre:'Messagerie professionnelle', date:annee+'-01-15', presents:8},
      {id:'atelier-demo-2', titre:'Organisation des fichiers', date:annee+'-02-12', presents:6}
    ],
    collegues:[
      {id:'demo-a', prenom:'Lina', nom:'FICTIF', fonction:'ATTEE', service:'Éducation', site:'Collège de démonstration'},
      {id:'demo-b', prenom:'Noé', nom:'EXEMPLE', fonction:'Agent administratif', service:'Ressources', site:'Site de démonstration'},
      {id:'demo-c', prenom:'Camille', nom:'DÉMONSTRATION', fonction:'Agent technique', service:'Bâtiments', site:'Atelier de démonstration'}
    ],
    fiches:{'demo-a':{ateliers:['atelier-demo-1'], suites:[{titre:'Revoir les règles de classement', terminee:false}]}}
  };
}

function VueSuiviColleguesDemo({donnees,onChange}){
  const [ouvert,setOuvert]=React.useState(false);
  const [atelierId,setAtelierId]=React.useState(()=>donnees.ateliers[0]?.id??null);
  const [ficheId,setFicheId]=React.useState(null);
  const [selection,setSelection]=React.useState([]);
  const [recherche,setRecherche]=React.useState('');
  const [creationFiche,setCreationFiche]=React.useState(false);
  const [message,setMessage]=React.useState('');
  const {ateliers,collegues,fiches}=donnees;
  const atelier=ateliers.find(a=>a.id===atelierId);
  const collegue=collegues.find(c=>c.id===ficheId);
  const fiche=fiches[ficheId];
  const fichesLiees=collegues.filter(c=>fiches[c.id]?.ateliers.includes(atelierId));
  const choix=collegues.filter(c=>!fichesLiees.includes(c));
  const termes=stripAccents(recherche.trim()).split(/\s+/).filter(Boolean);
  const choixFiltres=choix.filter(c=>{
    const texte=stripAccents([c.prenom,c.nom,c.fonction,c.service,c.site].join(' '));
    return termes.every(t=>texte.includes(t));
  });
  const participations=ateliers.reduce((total,a)=>total+a.presents,0);
  const suitesOuvertes=Object.values(fiches).reduce((total,f)=>total+f.suites.filter(s=>!s.terminee).length,0);
  const bouton=(texte,onClick,props={})=>CE('button',{type:'button',className:'btn btn-secondary btn-sm',onClick,...props},texte);
  const action=(texte,disabled=false)=>CE('button',{type:'submit',className:'btn btn-primary btn-sm',disabled},texte);
  const grille={display:'grid',gap:12};
  const rangee={display:'flex',gap:8,flexWrap:'wrap',alignItems:'center'};

  function ouvrirAtelier(id){
    setAtelierId(id);
    setSelection([]);
    setRecherche('');
    setCreationFiche(false);
    setMessage('');
  }

  function creerAtelier(event){
    event.preventDefault();
    const form=new FormData(event.currentTarget);
    const titre=String(form.get('titre')).trim();
    if(!titre) return;
    const nouveau={id:crypto.randomUUID(), titre, date:String(form.get('date')), presents:Number(form.get('presents'))};
    onChange(d=>({...d,ateliers:[...d.ateliers,nouveau]}));
    event.currentTarget.reset();
    ouvrirAtelier(nouveau.id);
    setMessage('Atelier fictif ajouté.');
  }

  function rattacher(event){
    event.preventDefault();
    const ids=selection.filter(id=>choix.some(c=>c.id===id));
    if(!atelier||!ids.length) return;
    onChange(d=>{
      const nouvellesFiches={...d.fiches};
      for(const id of ids){
        const existante=nouvellesFiches[id]??{ateliers:[],suites:[]};
        nouvellesFiches[id]={...existante,ateliers:[...new Set([...existante.ateliers,atelier.id])]};
      }
      return {...d,fiches:nouvellesFiches};
    });
    setSelection([]);
    setMessage(ids.length===1?'Atelier rattaché à la fiche.':`Atelier rattaché à ${ids.length} fiches.`);
  }

  function creerFiche(event){
    event.preventDefault();
    if(!atelier) return;
    const form=new FormData(event.currentTarget);
    const lire=champ=>String(form.get(champ)).trim();
    const prenom=lire('prenom');
    const nom=lire('nom');
    if(!prenom||!nom){
      setMessage('Renseignez le prénom et le nom du collègue fictif.');
      return;
    }
    const nouveau={id:crypto.randomUUID(),prenom,nom,fonction:lire('fonction'),service:lire('service'),site:lire('site')};
    onChange(d=>({
      ...d,
      collegues:[...d.collegues,nouveau],
      fiches:{...d.fiches,[nouveau.id]:{ateliers:[atelier.id],suites:[]}}
    }));
    setCreationFiche(false);
    setFicheId(nouveau.id);
    setMessage('Fiche créée et rattachée pour '+nomCollegueDemo(nouveau)+'.');
  }

  function ajouterSuite(event){
    event.preventDefault();
    const titre=String(new FormData(event.currentTarget).get('suite')).trim();
    if(!titre) return;
    onChange(d=>{
      const actuelle=d.fiches[ficheId];
      return {...d,fiches:{...d.fiches,[ficheId]:{...actuelle,suites:[...actuelle.suites,{titre,terminee:false}]}}};
    });
    event.currentTarget.reset();
  }

  function terminerSuite(index){
    onChange(d=>{
      const actuelle=d.fiches[ficheId];
      const suites=actuelle.suites.map((s,i)=>i===index?{...s,terminee:true}:s);
      return {...d,fiches:{...d.fiches,[ficheId]:{...actuelle,suites}}};
    });
  }

  return CE('section',{className:'card',style:grille,'aria-labelledby':'suivi-collegues-demo'},
    CE('div',{style:rangee},
      CE('h2',{id:'suivi-collegues-demo',style:{margin:0}},'Suivi des collègues'),
      bouton(ouvert?'Fermer le prototype':'Essayer le prototype',()=>setOuvert(v=>!v),{'aria-expanded':ouvert,'aria-controls':'suivi-collegues-demo-contenu'})),
    ouvert&&CE('div',{id:'suivi-collegues-demo-contenu',style:grille},
      CE('p',null,'Bac à sable. Utilisez des données fictives. Les essais sont effacés au rechargement.'),
      CE('p',null,'Choisissez un atelier pour rattacher un collègue ou créer sa fiche.'),
      CE('dl',{className:'kpi-strip-v2',style:{margin:0}},
        [['Ateliers internes',ateliers.length],['Participations',participations],
          ['Collègues suivis',Object.keys(fiches).length],['Suites ouvertes',suitesOuvertes]].map(([label,valeur])=>
          CE('div',{key:label,className:'kpi-mini-v2'},CE('dt',null,label),CE('dd',null,CE('b',null,valeur))))),
      CE('details',null,
        CE('summary',null,'Créer un atelier interne fictif'),
        CE('form',{onSubmit:creerAtelier,style:{...grille,marginTop:8}},
          CE('label',null,'Thème',CE('input',{name:'titre',required:true,maxLength:80,style:{width:'100%'}})),
          CE('label',null,'Date',CE('input',{name:'date',type:'date',required:true,defaultValue:todayLocal()})),
          CE('label',null,'Présents',CE('input',{name:'presents',type:'number',min:0,max:999,required:true,defaultValue:0})),
          CE('div',null,action('Ajouter dans l’historique fictif')))),
      CE('h3',null,'Historique des ateliers internes fictifs'),
      CE('ul',{style:{listStyle:'none',margin:0,padding:0,...grille}},
        ateliers.map(a=>CE('li',{key:a.id,style:rangee},
          bouton(a.titre,()=>ouvrirAtelier(a.id),{'aria-pressed':atelierId===a.id}),
          CE('span',null,`${fmtDate(a.date)} · ${a.presents} présent(s)`)))),
      atelier&&CE('section',{style:grille,'aria-labelledby':'suivi-atelier-demo'},
        CE('h3',{id:'suivi-atelier-demo'},atelier.titre),
        CE('div',null,bouton(creationFiche?'Fermer le formulaire':'Créer une fiche collègue',()=>{
          setCreationFiche(v=>!v);
          setMessage('');
        },{'aria-expanded':creationFiche,className:creationFiche?'btn btn-secondary btn-sm':'btn btn-primary btn-sm'})),
        creationFiche&&CE('form',{onSubmit:creerFiche,autoComplete:'off',style:grille,'aria-label':'Nouvelle fiche collègue'},
          CE('p',null,'La fiche sera rattachée à cet atelier. Saisissez une identité fictive.'),
          [['prenom','Prénom',true],['nom','Nom',true],['fonction','Fonction'],['service','Service'],['site','Site']].map(([champ,label,requis])=>
            CE('label',{key:champ},label,CE('input',{name:champ,required:!!requis,maxLength:80,style:{width:'100%'}}))),
          CE('div',null,action('Créer et rattacher la fiche'))),
        CE('form',{onSubmit:rattacher},
          CE('fieldset',{style:{padding:8}},
            CE('legend',null,'Rattacher un collègue'),
            choix.length>0&&CE('label',null,'Rechercher un collègue',
              CE('input',{type:'search',value:recherche,onChange:e=>setRecherche(e.target.value),style:{width:'100%'}})),
            choixFiltres.map(c=>CE('label',{key:c.id,style:rangee},
              CE('input',{type:'checkbox',checked:selection.includes(c.id),onChange:e=>{
                const coche=e.target.checked;
                setSelection(s=>coche?[...s,c.id]:s.filter(id=>id!==c.id));
              }}),[nomCollegueDemo(c),c.fonction,c.service,c.site,fiches[c.id]?'Fiche existante':'Nouvelle fiche'].filter(Boolean).join(' · '))),
            !choixFiltres.length&&CE('p',null,choix.length?'Aucun collègue trouvé.':'Tous les collègues de la démonstration sont déjà rattachés.'),
            selection.length>0&&CE('p',null,`${selection.length} collègue(s) sélectionné(s)`),
            action('Ajouter au suivi',!selection.length))),
        CE('p',{role:'status'},message),
        fichesLiees.length>0&&CE('div',{style:rangee},'Fiches rattachées',
          fichesLiees.map(c=>bouton(nomCollegueDemo(c),()=>setFicheId(c.id),{key:c.id,'aria-pressed':ficheId===c.id})))),
      Object.keys(fiches).length>0&&CE('div',{style:rangee},'Retrouver une fiche',
        collegues.filter(c=>fiches[c.id]).map(c=>bouton(nomCollegueDemo(c),()=>setFicheId(c.id),{key:c.id,'aria-pressed':ficheId===c.id}))),
      fiche&&CE('section',{style:grille,'aria-labelledby':'suivi-fiche-demo'},
        CE('h3',{id:'suivi-fiche-demo'},nomCollegueDemo(collegue)),
        CE('dl',{style:grille},[['Fonction',collegue.fonction],['Service',collegue.service],['Site',collegue.site]]
          .filter(([,valeur])=>valeur).map(([label,valeur])=>CE('div',{key:label,style:rangee},CE('dt',null,label),CE('dd',null,valeur)))),
        CE('h4',null,'Ateliers rattachés'),
        CE('ul',null,ateliers.filter(a=>fiche.ateliers.includes(a.id)).map(a=>CE('li',{key:a.id},a.titre+' · '+fmtDate(a.date)))),
        CE('h4',null,'Suites'),
        fiche.suites.length?CE('ul',null,fiche.suites.map((s,i)=>CE('li',{key:i,style:rangee},s.titre,
          s.terminee?CE('span',null,'Terminée'):bouton('Terminer la suite',()=>terminerSuite(i),{'aria-label':'Terminer la suite : '+s.titre})))):CE('p',null,'Aucune suite.'),
        CE('form',{key:ficheId,onSubmit:ajouterSuite,style:grille},
          CE('label',null,'Nouvelle suite fictive',CE('input',{name:'suite',required:true,maxLength:160,style:{width:'100%'}})),
          CE('div',null,action('Ajouter la suite'))))));
}

function App(){
  const [suiviDemo,setSuiviDemo]=React.useState(()=>API_PHP_URL.includes('/api-sandbox/')?donneesSuiviColleguesDemo():null);
  const[authed,setAuthed]          = React.useState(()=>!!window.authToken.get());
  const[view,setView]              = React.useState(()=>window.OLK_RECU?'planning':'accueil');   // lien de rendez-vous Outlook reçu (AG-058)
  const controleSaisie=React.useRef(null);
  const navScrollRef=React.useRef(null);
  React.useEffect(()=>{majIndiceNav(navScrollRef.current);});
  React.useEffect(()=>{const f=()=>majIndiceNav(navScrollRef.current);window.addEventListener('resize',f);return()=>window.removeEventListener('resize',f);},[]);
  // Date d'ouverture de Gestion ordi depuis l'alerte d'une tuile (05/10/2026),
  // oubliée dès qu'on quitte l'onglet.
  const[dateGestionOrdi,setDateGestionOrdi]=React.useState(null);
  React.useEffect(()=>{if(view!=='gestion_ordi')setDateGestionOrdi(null);},[view]);
  const[nbNouveautes,marquerNouveautes]=useNouveautes();
  // Signaler (AG-016) : pastille si un de ses tickets a reçu une réponse ;
  // l'onglet d'où l'on vient pré-remplit « onglet concerné ».
  const[nbTickets,marquerTickets]=useTicketsPastille(false);
  const ongletAvantSignaler=React.useRef('');
  React.useEffect(()=>{if(view!=='signaler'&&VIEW_META_F[view])ongletAvantSignaler.current=VIEW_META_F[view].label;},[view]);
  // Usage des onglets : compteur anonyme, envoyé en un lot (shared.js).
  React.useEffect(()=>{ if(authed&&window.compterOnglet) window.compterOnglet('index',view); },[view,authed]);
  const[entries,setEntries]        = React.useState([]);
  const[loading,setLoading]        = React.useState(true);
  const[error,setError]            = React.useState(null);
  const[maintenance,setMaintenance]= React.useState(null); // null=checking, false=off, {msg}=on
  const[newEntries,setNewEntries]   = React.useState([]);
  const[seenIds,setSeenIds]        = React.useState(new Set());
  const[filtreConseiller,setFiltreConseiller] = React.useState(null);
  const lienRappel=React.useRef();
  if(lienRappel.current===undefined)lienRappel.current=lireLienRappel();
  const[ouvertureRappel,setOuvertureRappel]=React.useState(null);
  const[editingId,setEditingId]    = React.useState(null);
  const[prefillData,setPrefillData] = React.useState(null);
  // Années chargées (13/10/2026) : par défaut l'année en cours et la suivante ;
  // un choix déjà enregistré reçoit l'année suivante une seule fois (drapeau
  // par année), le conum peut ensuite la décocher.
  const[annee,setAnneeState]       = React.useState(()=>{
    const c=new Date().getFullYear(),drapeau=lsKey('f_annee_plus_'+(c+1));
    let v=null;try{v=localStorage.getItem(lsKey('f_annee'));}catch(_){}
    try{
      if(!v)v=anneesParDefaut(c);
      else if(!localStorage.getItem(drapeau)){v=ajouterAnnee(v,c+1);localStorage.setItem(lsKey('f_annee'),v);}
      localStorage.setItem(drapeau,'1');
    }catch(_){v=v||anneesParDefaut(c);}
    const anneeRappel=lienRappel.current?.annee;
    // Charger l'année du lien avec getAll, sans changer le choix mémorisé.
    return anneeRappel&&!anneeIncluse(v,anneeRappel)?anneeRappel:v;});
  const[visibility,setVisibility]   = React.useState(visibiliteEffective({}));
  const[lists,setLists]            = React.useState({
    statuts:[...STATUTS_DEFAULT],conseillers:[...CONSEILLERS_DEFAULT],
    publics:[...PUBLICS_DEFAULT],materiels:[...MATERIELS_DEFAULT],structures:[]
  });
  const[lastSync,setLastSync]      = React.useState(null);
  const[online,setOnline]          = React.useState(navigator.onLine);
  const[showPicker,setShowPicker]   = React.useState(false);
  const[inactifsSet,setInactifsSet] = React.useState(new Set());
  // Mode API (AG-011) : liste de connexion tirée de getComptes public (noms
  // des comptes actifs), getAll n'étant plus lisible avant connexion.
  const[nomsConnexion,setNomsConnexion] = React.useState([]);
  // Lien « mot de passe oublié » reçu par mail (?reinit=…, mode API).
  const[jetonReinit,setJetonReinit] = React.useState(()=>window.jetonReinitUrl());
  const[sidebarPinned,setSidebarPinned] = React.useState(()=>localStorage.getItem(lsKey('sidebar_pinned'))==='1');
  const[darkMode,setDarkMode]=React.useState(()=>localStorage.getItem(lsKey('f_dark'))==='1');
  React.useEffect(()=>{document.documentElement.setAttribute('data-theme',darkMode?'dark':'light');localStorage.setItem(lsKey('f_dark'),darkMode?'1':'0');},[darkMode]);

  // Un token peut déjà être présent en sessionStorage au chargement (login
  // précédent dans cet onglet, ou déjà connecté sur admin.html — sessionStorage
  // est partagé entre les pages d'une même origine et survit à un simple
  // rechargement). Dans ce cas authed démarre déjà à true et VueLoginIndex ne
  // s'affiche jamais : sans ce useEffect on retombait sur l'ancien écran
  // "Qui êtes-vous ?" (VueAccueilStatic) au lieu de rester identifié.
  React.useEffect(()=>{
    if(authed&&!filtreConseiller){
      const stored=sessionStorage.getItem('gs_conseiller');
      if(stored) handleChoixConseiller(stored);
    }
  },[]);

  // ── Helpers ───────────────────────────────────────────────────
  function setAnnee(v){ localStorage.setItem(lsKey('f_annee'),v); setAnneeState(v); }
  function resetConseiller(){ setFiltreConseiller(null); }
  function retourAccueil(){
    if(controleSaisie.current&&!controleSaisie.current.confirmerSortie())return;
    resetConseiller();setView('accueil');
  }
  // ── Déconnexion automatique après 30 min d'inactivité (24/09/2026) ──────
  // Même règle que l'Admin, pour les postes partagés (médiathèques, lieux
  // d'accueil) : une session oubliée restait ouverte jusqu'à 6 h. Clé propre
  // à Index : l'activité sur l'Admin ne prolonge pas Index. EXCEPTION
  // volontaire : jamais pendant la saisie d'un atelier. La saisie reste en
  // mémoire entre les onglets (25/10/2026), mais pas après fermeture ou
  // rechargement ; le compteur reprend en sortant du formulaire.
  const vueCourante=React.useRef(view);
  vueCourante.current=view;
  React.useEffect(()=>{
    if(!authed) return;
    const CLE=lsKey('idx_derniere_activite'), DELAI=30*60*1000;
    const toucher=()=>{ try{ localStorage.setItem(CLE,String(Date.now())); }catch(_){} };
    const expirer=()=>{
      if(vueCourante.current==='saisie') return false;
      let dernier=0; try{ dernier=parseInt(localStorage.getItem(CLE)||'0',10); }catch(_){}
      if(!(dernier>0&&Date.now()-dernier>DELAI)) return false;
      window.authToken.clear();
      setAuthed(false); setFiltreConseiller(null); setShowPicker(false); setView('accueil');
      showToast('⏱️ Déconnecté après 30 min d’inactivité.',false);
      return true;
    };
    // Page rechargée : l'ancienne activité est regardée avant d'être
    // renouvelée (audit Codex du 06/10/2026). La connexion la pose (onSuccess).
    if(!expirer()) toucher();
    const minuteur=setInterval(expirer,60*1000);
    const auRetour=()=>{ if(!expirer()) toucher(); };
    const activite=()=>{ if(!expirer()) toucher(); };
    window.addEventListener('focus',auRetour);
    ['keydown','mousedown','touchstart'].forEach(t=>window.addEventListener(t,activite,{passive:true}));
    return()=>{
      clearInterval(minuteur);
      window.removeEventListener('focus',auRetour);
      ['keydown','mousedown','touchstart'].forEach(t=>window.removeEventListener(t,activite));
    };
  },[authed]);
  function handleLogout(){
    const saisie=controleSaisie.current;
    if(saisie&&!saisie.confirmerSortie(saisie.modifiee?'Se déconnecter et abandonner la saisie en cours ?':undefined))return;
    if(!saisie?.modifiee&&!window.confirm('Se déconnecter ?'))return;
    window.authToken.clear();
    setAuthed(false);
    setFiltreConseiller(null);
    setShowPicker(false);
    setView('accueil');
  }
  function togglePin(){ setSidebarPinned(p=>{ const n=!p; localStorage.setItem(lsKey('sidebar_pinned'),n?'1':'0'); return n; }); }
  // Jeton refusé par l'API (expiré après 6 h, compte désactivé) : retour à
  // l'écran de connexion au lieu d'un écran d'erreur (AG-011, amendement 3).
  React.useEffect(()=>{
    const f=()=>{ window.authToken.clear(); setAuthed(false); setFiltreConseiller(null); setShowPicker(false); setView('accueil'); setError(null); };
    window.addEventListener('ateliers:auth-expiree',f);
    return()=>window.removeEventListener('ateliers:auth-expiree',f);
  },[]);

  const isFirstLoad=React.useRef(true);
  const errorRef=React.useRef(null);
  errorRef.current=error;

  // ── Chargement v11.0 — fetchAll single-flight ─
  async function loadData(attempt=1, silent=false){
    if(!silent) setLoading(true);
    setError(null);

    // Plus de cache des ateliers dans localStorage (audit du 01/10/2026) : la
    // copie restait sur le poste après déconnexion. Il masquait les pertes de
    // réponse de Google, disparues avec Alwaysdata ; NextStep n'en a jamais eu.
    // Les copies restantes sont effacées par purgerCacheAteliers (utils.js).

    try{
      // fetchAll porte seul les tentatives (3 essais échelonnés, budget borné).
      const jetonRappel=lienRappel.current&&window.authToken.get();
      const data=await fetchAll(annee,{force:true});
      // La maintenance voyage dans getAll (GAS la renvoie aux appels non-admin)
      // — un getConfig séparé pour la même information faisait un aller-retour
      // de plus au démarrage, sur un réseau qui en perd déjà.
      if(data.maintenance){ setMaintenance({msg:data.msg||''}); setLoading(false); return; }
      setMaintenance(false);
      const incoming = data.entries||[];
      setEntries(incoming);
      if(data.lists){
        const l=data.lists;
        const nl={
          statuts:(Array.isArray(l.statuts)&&l.statuts.length)?l.statuts:[...STATUTS_DEFAULT],
          conseillers:(Array.isArray(l.conseillers)&&l.conseillers.length)?l.conseillers:[...CONSEILLERS_DEFAULT],
          publics:(Array.isArray(l.publics)&&l.publics.length)?l.publics:[...PUBLICS_DEFAULT],
          materiels:(Array.isArray(l.materiels)&&l.materiels.length)?l.materiels:[...MATERIELS_DEFAULT],
          structures:Array.isArray(l.structures)?l.structures:[]
        };
        setLists(nl);STATUTS=[...nl.statuts];CONSEILLERS=[...nl.conseillers];PUBLICS=[...nl.publics];MATERIELS=[...nl.materiels];STRUCTURES=[...nl.structures];
      }
      const visibilite=data.visibility?visibiliteEffective(data.visibility):visibility;
      if(data.visibility)setVisibility(visibilite);
      if(lienRappel.current&&jetonRappel&&jetonRappel===window.authToken.get()){
        const rappel=lienRappel.current;
        lienRappel.current=null;
        if(location.hash===rappel.fragment)history.replaceState(history.state,'',location.pathname+location.search);
        const atelier=rappel.id&&incoming.find(e=>e._id===rappel.id);
        if(!rappel.id)showToast('Ce lien de rappel est invalide.',false);
        else if(!atelier||!visibilite.historique)showToast('Cet atelier est introuvable ou inaccessible.',false);
        else{
          setOuvertureRappel({atelier,volet:rappel.volet});
          setView('historique');
        }
      }
      if(data.conseiller_colors) applyColors(data.conseiller_colors);
      // Vacances scolaires de Bordeaux (AG-057) : utilisées par la saisie et les Anomalies.
      if(data.vacances)window.VACANCES_SCOLAIRES=data.vacances;
      if(data.stockOrdinateurs) STOCK_ORDINATEURS=parseInt(data.stockOrdinateurs)||STOCK_ORDINATEURS;
      if(Array.isArray(data.materielsCaches)) MATERIELS_CACHES=data.materielsCaches;
      if(Array.isArray(data.conseillers_inactifs)) setInactifsSet(new Set(data.conseillers_inactifs));
      setLastSync(new Date());
      setSeenIds(prev=>{
        if(prev.size===0){const nv=nouveauxAuChargement(incoming,true);setNewEntries(nv);return new Set(incoming.map(e=>e._id));}
        const moiNom=(window.authToken&&window.authToken.getMoi&&window.authToken.getMoi())||'';const nouvs=incoming.filter(e=>!prev.has(e._id)&&!!moiNom&&(e.conseiller===moiNom||e.co_animateur===moiNom));   // Index : seulement ses ateliers (30/11/2026)
        if(nouvs.length>0) setNewEntries(n=>[...nouvs,...n]);
        return new Set(incoming.map(e=>e._id));
      });
      setLoading(false);
    }catch(err){
      // fetchAll a déjà épuisé ses tentatives : on affiche, sans relancer.
      setError('Impossible de charger : '+err.message);
      setLoading(false);
    }
  }

  React.useEffect(()=>{
    const on=()=>setOnline(true);
    const off=()=>setOnline(false);
    window.addEventListener('online',on);
    window.addEventListener('offline',off);
    return()=>{ window.removeEventListener('online',on); window.removeEventListener('offline',off); };
  },[]);

  React.useEffect(()=>{
    if(!showPicker)return;
    const close=()=>setShowPicker(false);
    document.addEventListener('mousedown',close);
    return()=>document.removeEventListener('mousedown',close);
  },[showPicker]);

  React.useEffect(()=>{loadCommunes47().catch(()=>{});},[]);

  // getAll part dès le montage, en parallèle des autres appels : GAS
  // n'exécute PAS une requête à la fois par projet (doGet observés se
  // chevauchant dans les Exécutions Apps Script). Les enchaîner ferait
  // dépendre chaque appel du sort du précédent, sans rien y gagner.
  // Mode API : getAll exige un jeton, il part donc après la connexion
  // (AG-011) ; authed entre alors dans les dépendances.
  React.useEffect(()=>{
    if(!authed) return;
    if(isFirstLoad.current){isFirstLoad.current=false;loadData();}
    else{setSeenIds(new Set());loadData();}
  },[annee,authed]);

  // Mode API : getComptes public rend les noms actifs et la maintenance
  // (seules infos utiles avant connexion) ; les inactifs arrivent avec getAll.
  React.useEffect(()=>{
    apiFetch('getComptes').then(res=>{
      if(!res.ok||!res.comptes)return;
      // Superviseurs absents d'Index : l'API les écarte déjà ; ce filtre couvre
      // le cas d'une session admin encore ouverte (liste complète, avec rôle).
      setNomsConnexion(res.comptes.filter(c=>c.role!=='superviseur').map(c=>c.conseiller).filter(Boolean));
      if(res.maintenance) setMaintenance({msg:res.maintenance_msg||''});
    }).catch(()=>{
      // API coupée (coupure d'urgence : 403 sans en-tête CORS, donc le
      // navigateur ne rend qu'une erreur réseau, sans code HTTP) ou hors
      // service : message par défaut de MaintenanceScreen, pas une liste
      // vide. Un getAll réussi le retire (loadData).
      setMaintenance({msg:''});
    });
  },[]);

  // L'appel getConfig dédié qui vivait ici est supprimé : il ne servait qu'à
  // lire le drapeau maintenance, que getAll rapporte déjà (voir loadData).
  // C'était un aller-retour GAS de plus à chaque ouverture de page, pour une
  // information qui arrivait de toute façon.

  // Onglet caché = pas d'appel : un onglet Index oublié en arrière-plan
  // ne doit pas ajouter de getAll superflu toutes les 5 min pour rien.
  // Pas connecté non plus : un poste laissé sur l'écran de connexion (cas
  // courant en accueil du public) rappelait GAS toutes les 5 min sans que
  // personne n'attende la moindre donnée.
  React.useEffect(()=>{
    if(!authed) return;
    const id=setInterval(()=>{ if(document.visibilityState==='visible'&&!errorRef.current) loadData(1,true); },5*60*1000);
    return()=>clearInterval(id);
  },[annee,authed]);

  React.useEffect(()=>{
    const label=view==='accueil'?'Accueil':VIEW_META_F[view]?.label||view;
    document.title=`${label} — Ateliers Inclusion Numérique`;
  },[view]);

  // ── Handlers ──────────────────────────────────────────────────
  // Plus de logAccesIndex (retiré de NextStep le 18/09/2026, d'ici le
  // 26/09/2026) : checkPassword journalise déjà la connexion côté API. Perdu :
  // la trace des changements de conseiller en cours de session.
  function handleChoixConseiller(nom){
    setFiltreConseiller(nom);
    setShowPicker(false);
    // Lien de rendez-vous Outlook reçu (AG-058) : arrivée sur le Planning, où se trouve la confirmation.
    setView(window.OLK_RECU&&visibility.planning?'planning':visibility.historique?'historique':visibility.calendrier?'calendrier':visibility.saisie?'saisie':'dashboard');
    if(nom) sessionStorage.setItem('gs_conseiller', nom);
  }
  function handleEdit(id){if(controleSaisie.current&&!controleSaisie.current.demanderRemplacement())return;setEditingId(id);setPrefillData(null);setView('saisie');}
  // Calendrier / Agenda (08/10/2026) : clic sur une case, import ICS.
  function handleNouveauLe(date,conseiller,demi){if(controleSaisie.current&&!controleSaisie.current.demanderRemplacement())return;setEditingId(null);setPrefillData({_creneau:date,_conseiller:conseiller||'',_demi:demi||''});setView('saisie');}
  function handleCycleCreneaux(liste,conseiller){if(controleSaisie.current&&!controleSaisie.current.demanderRemplacement())return;setEditingId(null);setPrefillData({_cycle:liste,_conseiller:conseiller||''});setView('saisie');}
  function handleImportICS(){if(controleSaisie.current&&!controleSaisie.current.demanderRemplacement())return;setEditingId(null);setPrefillData({_importICS:true});setView('saisie');}
  // ── Application locale d'une écriture déjà confirmée par GAS ───────────
  // Une modification ou une suppression déclenchait jusqu'ici un loadData()
  // complet : deux allers-retours au lieu d'un, le second étant le plus lent
  // de tous (actionSaveEntry invalide le cache getAll juste avant, la
  // relecture repart donc de la feuille). La création n'a jamais eu ce
  // détour — elle s'insère localement via onNewEntry. On aligne le reste.
  // Compromis assumé : l'écran reflète ce qu'on a envoyé, pas ce que la
  // feuille a stocké. Les deux ne peuvent diverger que si GAS reformate la
  // donnée ; le prochain rechargement réel (auto 5 min, changement d'année,
  // bouton Rafraîchir) resynchronise.
  function appliquerEntree(entry){
    if(!entry||!entry._id)return;
    setEntries(prev=>{
      const i=prev.findIndex(e=>e._id===entry._id);
      if(i<0) return anneeIncluse(annee,entry.date)?[entry,...prev]:prev;
      const next=[...prev];next[i]={...next[i],...entry};return next;
    });
    setLastSync(new Date());
  }
  function retirerEntree(id){ setEntries(prev=>prev.filter(e=>e._id!==id)); setLastSync(new Date()); }
  // Points d'entrée pour shared.js (entreeSauvegardee) : même mécanisme que
  // NextStep. La Corbeille (restauration) l'appelait déjà sans qu'il existe.
  React.useEffect(()=>{
    window.__entreeSauvegardee = appliquerEntree;
    window.__entreeSupprimee   = retirerEntree;
    return()=>{ window.__entreeSauvegardee=null; window.__entreeSupprimee=null; };
  }); // sans dépendances : appliquerEntree lit `annee`, il faut la version du dernier rendu.
  // isNewEntry=true : le(s) nouvel(aux) atelier(s) est/sont déjà dans `entries`
  // via onNewEntry (insertion locale) — inutile d'attendre un aller-retour
  // GAS complet pour afficher Historique. Le prochain rechargement réel
  // (auto 5 min, ou manuel) resynchronise avec le serveur. Une modification
  // (édition) n'a pas ce raccourci : loadData() reste nécessaire.
  function handleSaved(isNewEntry,entry){ if(!isNewEntry) appliquerEntree(entry); setView('historique'); }
  async function handleDelete(id){
    try{const res=await apiFetch('delete',{_id:id});if(!suppressionAboutie(res))throw new Error(res.error);showToast('✅ Atelier supprimé');retirerEntree(id);}
    catch(err){showToast('❌ '+err.message,false);}
  }
  function handleDuplicate(entry){
    if(controleSaisie.current&&!controleSaisie.current.demanderRemplacement())return;
    const{_id,_n,date,horaire,ampm,inscrits,presents,remarques,...rest}=entry;
    setPrefillData({...rest});setEditingId(null);setView('saisie');
  }

  const conseillerActifs = React.useMemo(()=>lists.conseillers.filter(c=>!inactifsSet.has(c)),[lists.conseillers,inactifsSet]);

  // ── Vue Accueil ───────────────────────────────────────────────
  // maintenance===null (réponse pas encore arrivée) est traité comme "pas en
  // maintenance" : on affiche la landing tout de suite, sans attendre. Seule
  // une confirmation positive de getConfig bascule sur MaintenanceScreen.
  if(maintenance && maintenance!==false) return CE(MaintenanceScreen,{msg:maintenance.msg});

  if(jetonReinit){
    return CE('div',{className:'accueil-wrap'},CE('div',{className:'accueil-card'},
      CE(VueReinitMotDePasse,{jeton:jetonReinit,onFini:()=>setJetonReinit(null)})));
  }

  if(!authed){
    return CE(VueLoginIndex,{
      conseillers:nomsConnexion.length?nomsConnexion:lists.conseillers,
      onSuccess:(nom,res)=>{ try{ localStorage.setItem(lsKey('idx_derniere_activite'),String(Date.now())); }catch(_){} window.onLoginSuccess(nom,res); setAuthed(true); handleChoixConseiller(nom, true); }
    });
  }

  if(view==='accueil'){
    const now=new Date();
    const moisKey=`${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}`;
    // Mois précédent pour la tendance
    const prevDate=new Date(now.getFullYear(),now.getMonth()-1,1);
    const prevKey=`${prevDate.getFullYear()}-${String(prevDate.getMonth()+1).padStart(2,'0')}`;
    const statsMois={};const statsPrev={};const statsRealises={};const statsAnnules={};
    entries.forEach(e=>{
      if(!e.conseiller) return;
      if(e.date&&e.date.startsWith(moisKey)){
        statsMois[e.conseiller]=(statsMois[e.conseiller]||0)+1;
        if(e.statut==='Réalisé') statsRealises[e.conseiller]=(statsRealises[e.conseiller]||0)+1;
        if(e.statut==='Annulé')  statsAnnules[e.conseiller]=(statsAnnules[e.conseiller]||0)+1;
      }
      if(e.date&&e.date.startsWith(prevKey)) statsPrev[e.conseiller]=(statsPrev[e.conseiller]||0)+1;
    });

    return CE('div',null,
      CE('nav',{style:{background:NAV_DEFAULT_COLOR}},
        CE('span',{className:'logo'},'🖥️ Ateliers Inclusion Numérique'),
        loading&&CE('span',{style:{fontSize:11,color:'rgba(255,255,255,.6)',marginLeft:8,display:'flex',alignItems:'center',gap:5}},
          CE('span',{className:'spinner',style:{borderTopColor:'rgba(255,255,255,.8)',borderColor:'rgba(255,255,255,.2)'}}),
          'Chargement…'),
        CE('button',{onClick:()=>setDarkMode(d=>!d),style:{background:'none',border:'none',cursor:'pointer',fontSize:18,padding:'2px 6px',lineHeight:1,marginLeft:'auto'},'aria-label':'Mode sombre'},darkMode?'☀️':'🌙')
      ),
      CE('div',{className:'main'},
        error
          ? CE('div',{className:'error-box'},CE('strong',null,'❌ Impossible de charger'),CE('span',null,error),CE('button',{className:'btn btn-primary',onClick:()=>loadData()},'🔄 Réessayer'))
          : CE('div',null,
              // Le seul retour visuel était un « Chargement… » de 11 px dans la
              // barre du haut : la landing semblait figée pendant les ~20 s du
              // getAll. AttenteGAS dit où on en est, avec un compteur.
              loading&&CE(AttenteGAS,null),
              !loading&&entries.length>0&&CE('div',{className:'accueil-stats'},
                lists.conseillers.map(c=>{
                  const n=statsMois[c]||0;
                  const prev=statsPrev[c]||0;
                  const diff=n-prev;
                  const trendIco=diff>0?'↑':diff<0?'↓':'→';
                  const trendColor=diff>0?'#16a34a':diff<0?'#dc2626':'#9ca3af';
                  const color=conseillerColor(c);
                  const realises=statsRealises[c]||0;
                  const annules=statsAnnules[c]||0;
                  const base=n-annules;
                  const taux=base>0?Math.round(realises/base*100):null;
                  const tauxColor=taux===null?'#9ca3af':taux>=75?'#16a34a':taux>=50?'#d97706':'#dc2626';
                  return CE('div',{key:c,className:'accueil-stat-chip',style:{background:color+'12',border:`1px solid ${color}30`,color}},
                    CE('span',{style:{fontWeight:700}},c.split(' ')[0]),
                    CE('span',{className:'accueil-stat-count',style:{background:color}},n),
                    CE('span',{style:{fontSize:10,color:'var(--text-3)'}},'ce mois'),
                    taux!==null&&CE('span',{style:{fontSize:10,fontWeight:700,color:tauxColor}},taux+'%'),
                    prev>0&&CE('span',{className:'accueil-stat-trend',style:{color:trendColor}},`${trendIco}${Math.abs(diff)}`)
                  );
                })
              ),
              CE(VueAccueilStatic,{onChoix:handleChoixConseiller,conseillers:lists.conseillers})
            )
      ),
      CE('div',{id:'toast',className:'toast',style:{opacity:0}})
    );
  }

  // ── Vue principale avec bottom nav ────────────────────────────
  const accentColor = filtreConseiller ? conseillerColor(filtreConseiller) : NAV_DEFAULT_COLOR;
  const meta = VIEW_META_F[view]||{ico:'📄',label:view,group:''};
  const dateLabel = new Date().toLocaleDateString('fr-FR',{weekday:'short',day:'numeric',month:'long'});

  // Bouton bottom nav
  const navBtn=(v,ico,lbl,visible=true)=>visible&&CE('button',{
    key:v,
    className:'bnav-btn'+(view===v?' active':''),
    onClick:()=>setView(v),
    'aria-label':lbl,
    'aria-current':view===v?'page':undefined
  },
    CE('span',{className:'bnav-ico','aria-hidden':'true'},ico),
    CE('span',{className:'bnav-lbl'},lbl)
  );

  return CE('div',{className:'app-shell-v2'},

    // ── Topbar compacte ──────────────────────────────────────
    CE('header',{className:'app-topbar-v2',style:{borderBottom:`2px solid ${accentColor}`}},
      CE('div',{className:'app-topbar-v2-left'},
        CE('span',{style:{fontSize:16},'aria-hidden':'true'},meta.ico),
        CE('span',{className:'app-topbar-v2-title'},meta.label),
        meta.group&&CE('span',{className:'app-topbar-v2-sub'},'— '+meta.group)
      ),
      CE('div',{className:'app-topbar-v2-right'},
        !online&&CE('span',{className:'offline-badge'},'📡'),
        loading&&CE('span',{className:'spinner',style:{borderTopColor:accentColor,borderColor:'var(--border)'}}),
        !loading&&lastSync&&CE('span',{className:'topbar-sync-info'},
          lastSync.toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'})
        ),
        CE('button',{onClick:()=>setDarkMode(d=>!d),style:{background:'none',border:'none',cursor:'pointer',fontSize:18,padding:'2px 4px',lineHeight:1},'aria-label':'Mode sombre'},darkMode?'☀️':'🌙'),
        CE(ChoixAnnees,{className:'topbar-year-sel',value:annee,onChange:setAnnee,title:'Années chargées'}),
        CE('button',{onClick:()=>setView('nouveautes'),title:'Nouveautés','aria-label':'Nouveautés',style:{position:'relative',background:'none',border:'none',cursor:'pointer',fontSize:18,padding:'2px 10px 2px 4px',lineHeight:1}},'🆕',CE(PastilleNouveautes,{nb:nbNouveautes})),
        newEntries.length>0&&CE('button',{
          className:'topbar-notif-btn',
          onClick:()=>{window._clocheIds=newEntries.map(e=>e._id);setNewEntries([]);noterDernierNVu(entries);setView('historique');try{document.dispatchEvent(new Event('ateliers:cloche'));}catch(_){}}
        },'🔔 ',CE('span',{className:'notif-badge'},newEntries.length)),
        filtreConseiller&&CE('div',{style:{position:'relative'},onMouseDown:e=>e.stopPropagation()},
          CE('button',{
            className:'app-topbar-conseiller',
            style:{background:accentColor},
            onClick:()=>setShowPicker(p=>!p)
          }, filtreConseiller, CE('span',{style:{fontSize:10,opacity:.75}},' ▾')),
          showPicker&&CE('div',{className:'conseiller-picker'},
            conseillerActifs.map(c=>CE('div',{
              key:c,
              className:'conseiller-picker-item'+(c===filtreConseiller?' active':''),
              onClick:()=>handleChoixConseiller(c)
            },
              CE('span',{className:'conseiller-picker-dot',style:{background:conseillerColor(c)}}),
              c,
              c===filtreConseiller&&CE('span',{style:{marginLeft:'auto',fontSize:11,color:'var(--text-3)'}},'✓')
            ))
          )
        ),
        !filtreConseiller&&CE('button',{
          className:'topbar-changer-btn',
          onClick:retourAccueil
        },'Changer'),
        CE('button',{
          className:'topbar-changer-btn',
          title:'Déconnexion',
          onClick:handleLogout
        },'🚪')
      )
    ),

    // ── Contenu principal ────────────────────────────────────
    CE('main',{className:'app-main-v2'},
      error&&CE('div',{className:'error-box'},CE('strong',null,'❌ Impossible de charger'),CE('span',null,error),CE('button',{className:'btn btn-primary',onClick:()=>loadData()},'🔄 Réessayer')),
      loading&&!error&&CE('div',null,
        CE(AttenteGAS,null),
        [1,2,3].map(i=>CE('div',{key:i,className:'skeleton skeleton-card'}))
      ),
      visibility.saisie&&CE(SaisiePersistante,{key:'saisie-session',active:!loading&&!error&&view==='saisie'},CE(VueSaisie,{controleSaisie,conseillerDefaut:(()=>{try{return sessionStorage.getItem('gs_conseiller')||'';}catch(_){return '';}})(),entries,onSaved:handleSaved,onNewEntry:e=>{if(anneeIncluse(annee,e.date))setEntries(prev=>[e,...prev]);setNewEntries(n=>[e,...n]);setSeenIds(s=>{const ns=new Set(s);ns.add(e._id);return ns;});},lists,editingId,onClearEdit:()=>setEditingId(null),prefillData,onClearPrefill:()=>setPrefillData(null),accentColor:conseillerColor(filtreConseiller||'')})),
      !loading&&!error&&CE('div',{className:'view-anim',key:view+'_'+(filtreConseiller||'all')},
        view==='historique'&&visibility.historique&&CE(VueHistorique,{ouvertureRappel,onRappelOuvert:setOuvertureRappel,onOuvrirGestionOrdi:visibility.gestion_ordi?(d=>{setDateGestionOrdi(d||null);setView('gestion_ordi');}):null,entries,onEdit:handleEdit,onDelete:handleDelete,onRefresh:()=>loadData(),onEntryUpdated:appliquerEntree,onDuplicate:handleDuplicate,initConseiller:filtreConseiller,onResetConseiller:()=>{},canDelete:true,onChangeConseiller:c=>setFiltreConseiller(c==='Tous'?null:c),suiviDemo:suiviDemo&&CE(VueSuiviColleguesDemo,{donnees:suiviDemo,onChange:setSuiviDemo})}),
        view==='agenda'&&visibility.agenda&&CE(VueAgendaSemaine,{onNouveau:visibility.saisie?handleNouveauLe:undefined,entries,onEdit:handleEdit,onDelete:handleDelete,onDuplicate:handleDuplicate,canDelete:true,initConseiller:filtreConseiller,accentColor}),
        view==='planning'&&visibility.planning&&CE(VuePlanning,{annees:annee,onCycle:visibility.saisie?handleCycleCreneaux:undefined,onNouveau:visibility.saisie?handleNouveauLe:undefined,conseillerFixe:(()=>{try{return sessionStorage.getItem('gs_conseiller')||'';}catch(_){return '';}})(),entries,onEdit:handleEdit,onDelete:handleDelete,onDuplicate:handleDuplicate,canDelete:true,accentColor,conseillers:conseillerActifs}),
        view==='calendrier'&&visibility.calendrier&&CE(VueCalendrier,{onNouveau:visibility.saisie?handleNouveauLe:undefined,onImportICS:visibility.saisie?handleImportICS:undefined,entries,onEdit:handleEdit,onDelete:handleDelete,onRefresh:()=>loadData(),onEntryUpdated:appliquerEntree,onDuplicate:handleDuplicate,initConseiller:filtreConseiller,onResetConseiller:()=>{},canDelete:true,onChangeConseiller:c=>setFiltreConseiller(c==='Tous'?null:c)}),
        view==='dashboard'&&visibility.dashboard&&CE(VueDashboardTabs,{entries,anneesChargees:annee,conseillers:lists.conseillers,sansBilans:true}),
        view==='bilans'&&visibility.bilans&&CE(VueMesBilans,{entries,anneesChargees:annee}),
        view==='carte'&&visibility.carte&&CE(VueCarte,{entries,active:view==='carte'}),
        view==='roadmap'&&visibility.roadmap&&CE(VueRoadmap,{entries,annee:anneeReference(annee),conseillers:lists.conseillers}),
        view==='gestion_ordi'&&visibility.gestion_ordi&&CE(VueGestionOrdi,{key:'go_'+(dateGestionOrdi||''),dateInitiale:dateGestionOrdi,entries,onEdit:handleEdit,onDelete:handleDelete,onDuplicate:handleDuplicate,canDelete:true}),
        view==='bingo'&&visibility.bingo&&CE(VueBingo,{entries}),
        view==='corbeille'&&visibility.corbeille&&CE(VueCorbeille,null),
        view==='nouveautes'&&CE(VueNouveautes,{onVu:marquerNouveautes}),
        view==='signaler'&&CE(VueTickets,{admin:false,onVu:marquerTickets,ongletCourant:ongletAvantSignaler.current,onglets:Object.keys(VIEW_META_F).filter(k=>k!=='signaler'&&k!=='nouveautes'&&(visibility[k]||k==='saisie')).map(k=>VIEW_META_F[k].label)})
      )
    ),

    // ── Bottom nav scrollable ───────────────────────────────
    CE('nav',{className:'bottom-nav-v2','aria-label':'Navigation principale'},
      CE('div',{className:'bottom-nav-scroll',ref:navScrollRef,onScroll:e=>majIndiceNav(e.currentTarget)},
        navBtn('saisie',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M12 5v14M5 12h14'})),
          'Nouveau', visibility.saisie),
        navBtn('historique',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01'})),
          'Historique', visibility.historique),
        navBtn('agenda',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('rect',{x:3,y:4,width:18,height:18,rx:2}),CE('path',{d:'M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01'})),
          'Agenda', visibility.agenda),
        navBtn('planning',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M3 4v16M7 7h8M7 12h12M7 17h6'})),
          'Planning', visibility.planning),
        navBtn('calendrier',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('rect',{x:3,y:4,width:18,height:18,rx:2}),CE('path',{d:'M16 2v4M8 2v4M3 10h18'})),
          'Calendrier', visibility.calendrier),
        navBtn('carte',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('polygon',{points:'1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6'}),CE('line',{x1:8,y1:2,x2:8,y2:18}),CE('line',{x1:16,y1:6,x2:16,y2:22})),
          'Carte', visibility.carte),
        navBtn('roadmap',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M3 17l4-8 4 4 4-6 4 4'})),
          'Roadmap', visibility.roadmap),
        navBtn('gestion_ordi',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('rect',{x:2,y:4,width:20,height:13,rx:2}),CE('path',{d:'M8 21h8M12 17v4'})),
          'Gestion ordi', visibility.gestion_ordi),
        navBtn('dashboard',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M3 3v18h18'}),CE('rect',{x:7,y:10,width:3,height:8,rx:1}),CE('rect',{x:13,y:6,width:3,height:12,rx:1})),
          'Stats', visibility.dashboard),
        // Mes bilans (04/10/2026) : hors de Stats ; masquable par l'Admin.
        navBtn('bilans',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'}),CE('path',{d:'M14 2v6h6M8 13h8M8 17h5'})),
          'Mes bilans', visibility.bilans),
        navBtn('bingo',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('circle',{cx:12,cy:12,r:10}),CE('circle',{cx:12,cy:12,r:6}),CE('circle',{cx:12,cy:12,r:2})),
          'Bingo', visibility.bingo),
        navBtn('corbeille',
          CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6'})),
          'Corbeille', visibility.corbeille),
        // Nouveautés (01/10/2026) : aussi dans la barre du bas, où l'équipe
        // cherche ses rubriques sur téléphone ; pastille comme en haut.
        CE('div',{key:'nouveautes',style:{position:'relative',display:'flex'}},
          navBtn('nouveautes',
            CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M12 2l2.9 6.9L22 9.3l-5.5 4.8L18.2 21 12 17.3 5.8 21l1.7-6.9L2 9.3l7.1-.4z'})),
            'Nouveautés'),
          CE(PastilleNouveautes,{nb:nbNouveautes})),
        CE('div',{key:'signaler',style:{position:'relative',display:'flex'}},
          navBtn('signaler',
            CE('svg',{width:20,height:20,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:2,strokeLinecap:'round',strokeLinejoin:'round'},CE('path',{d:'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'})),
            'Contribuer'),
          CE(PastilleNouveautes,{nb:nbTickets,libelle:'réponse(s) à vos contributions'}))
      )
    ),

    CE('div',{id:'toast',className:'toast',style:{opacity:0}})
  );
}

ReactDOM.createRoot(document.getElementById('root')).render(CE(App));
