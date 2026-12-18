const API = '../backend/';
const $ = id => document.getElementById(id);
function mensaje(texto){ $('mensaje').textContent = texto; }
async function solicitar(archivo, opciones={}) {
  const respuesta = await fetch(API + archivo, opciones);
  const datos = await respuesta.json();
  if (!respuesta.ok || datos.error) throw new Error(datos.error || 'Ocurrió un error');
  return datos;
}
document.querySelectorAll('.tab').forEach(b=>b.addEventListener('click',()=>{
  document.querySelectorAll('.tab,.panel').forEach(x=>x.classList.remove('active'));
  b.classList.add('active'); $(b.dataset.panel).classList.add('active');
  if(b.dataset.panel==='reporte') cargarReporte();
}));
async function cargarEstudiantes(){
  try{
    const datos=await solicitar('estudiantes.php');
    $('listaEstudiantes').innerHTML=datos.map(e=>`<tr><td>${e.estudiante_id}</td><td>${e.nombre}</td><td>${e.apellido}</td><td>${e.fecha_nacimiento}</td><td>${e.grado}</td><td><button class="edit" onclick="editarEstudiante(${e.estudiante_id})">Editar</button><button class="delete" onclick="eliminarEstudiante(${e.estudiante_id})">Eliminar</button></td></tr>`).join('');
  }catch(e){mensaje(e.message)}
}
async function cargarProfesores(){
  try{
    const datos=await solicitar('profesores.php');
    $('listaProfesores').innerHTML=datos.map(p=>`<tr><td>${p.profesor_id}</td><td>${p.nombre}</td><td>${p.apellido}</td><td>${p.especialidad}</td><td>${p.email}</td><td><button class="edit" onclick="editarProfesor(${p.profesor_id})">Editar</button><button class="delete" onclick="eliminarProfesor(${p.profesor_id})">Eliminar</button></td></tr>`).join('');
  }catch(e){mensaje(e.message)}
}
$('formEstudiante').addEventListener('submit',async ev=>{
  ev.preventDefault();
  const id=$('estudiante_id').value;
  const datos={estudiante_id:id||null,nombre:$('est_nombre').value,apellido:$('est_apellido').value,fecha_nacimiento:$('fecha_nacimiento').value,grado:$('grado').value};
  try{await solicitar('estudiantes.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(datos)});ev.target.reset();$('estudiante_id').value='';mensaje('Estudiante guardado correctamente.');cargarEstudiantes();}
  catch(e){mensaje(e.message)}
});
$('formProfesor').addEventListener('submit',async ev=>{
  ev.preventDefault();
  const id=$('profesor_id').value;
  const datos={profesor_id:id||null,nombre:$('prof_nombre').value,apellido:$('prof_apellido').value,especialidad:$('especialidad').value,email:$('email').value};
  try{await solicitar('profesores.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(datos)});ev.target.reset();$('profesor_id').value='';mensaje('Profesor guardado correctamente.');cargarProfesores();}
  catch(e){mensaje(e.message)}
});
window.editarEstudiante=async id=>{
  try{const e=await solicitar('estudiantes.php?id='+id);$('estudiante_id').value=e.estudiante_id;$('est_nombre').value=e.nombre;$('est_apellido').value=e.apellido;$('fecha_nacimiento').value=e.fecha_nacimiento;$('grado').value=e.grado;window.scrollTo(0,0);}
  catch(err){mensaje(err.message)}
};
window.eliminarEstudiante=async id=>{
  if(!confirm('¿Eliminar este estudiante?'))return;
  try{await solicitar('estudiantes.php?id='+id,{method:'DELETE'});mensaje('Estudiante eliminado.');cargarEstudiantes();}
  catch(e){mensaje(e.message)}
};
window.editarProfesor=async id=>{
  try{const p=await solicitar('profesores.php?id='+id);$('profesor_id').value=p.profesor_id;$('prof_nombre').value=p.nombre;$('prof_apellido').value=p.apellido;$('especialidad').value=p.especialidad;$('email').value=p.email;window.scrollTo(0,0);}
  catch(err){mensaje(err.message)}
};
window.eliminarProfesor=async id=>{
  if(!confirm('¿Eliminar este profesor?'))return;
  try{await solicitar('profesores.php?id='+id,{method:'DELETE'});mensaje('Profesor eliminado.');cargarProfesores();}
  catch(e){mensaje(e.message)}
};
$('cancelarEst').onclick=()=>{$('formEstudiante').reset();$('estudiante_id').value='';};
$('cancelarProf').onclick=()=>{$('formProfesor').reset();$('profesor_id').value='';};
async function cargarReporte(){try{const r=await solicitar('reporte.php');$('totalEstudiantes').textContent=r.total_estudiantes;}catch(e){mensaje(e.message)}}
$('imprimir').onclick=()=>window.print();
cargarEstudiantes();cargarProfesores();
