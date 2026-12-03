
//Servidor Backend 
const URL = "http://127.0.0.1:5000/"

//Servicio 1: Petición para consulta

export const obtenerEstudiantes = async () => {
    const respuesta= await fetch(`${URL}/consultatodo`);
    if(!respuesta.ok){
         throw new Error("Error en la consulta");
    }
    return await respuesta.json();
}

//Servicio 2: Petición para guardar estudiante

export const guardarEstudiante = async (nombre,carrera) => {
    const formData = new FormData();
    formData.append("txtNombre",nombre);
    formData.append("txtCarrera",carrera);
const respuesta= await fetch(`${URL}/guardarAlumno`, {
        method: "POST",
        body: formData
    });
    if(!respuesta.ok){
        throw new Error("Error en el insert");
    }
    return await respuesta.json();
}

//Servicio 3: Petición para eliminar estudiante

export const eliminarEstudiante = async (id) => {
    const respuesta = await fetch(`${URL}/eliminarAlumno/${id}`, {
        method: "PUT"
    });
    if(!respuesta.ok){
        throw new Error("Error en la eliminación");
    }
    return await respuesta.json();
}