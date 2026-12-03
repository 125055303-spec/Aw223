
import Estudiante from "./components/Estudiante";
import "./App.css";
import {useState,useEffect} from "react";
import { obtenerEstudiantes,eliminarEstudiante,guardarEstudiante  } from "./services/estudianteService";

export default function App() {

  const [estudiantes, setEstudiantes] = useState([]);
  const [nombre, setNombre] = useState("");
  const [carrera, setCarrera] = useState("");

  //Manejador de carga de estudiantes

 const cargaEstudiantes = async () => {
    try {
      const datos = await obtenerEstudiantes();
      setEstudiantes(datos);
    } catch (error) {
      console.error(error);
    }
  };
  useEffect(() => {cargaEstudiantes(); }, []);

  //Manejador del envio del formulario

  const handlerAgregar = async (e) => {
    e.preventDefault();
   if(!nombre.trim() || !carrera.trim()) {
      alert("Por favor, complete todos los campos");
      return;
    }
    try {
      await guardarEstudiante(nombre, carrera);
      setNombre("");
      setCarrera("");
      cargaEstudiantes();
    } catch (error) {
      console.error(error);
    }
  };

  //Manejador de eliminación de estudiante

  const handlerEliminar = async (estudiante) => {
    const confirmar=window.confirm(`¿Estas seguro de eliminar al estudiante ${estudiante.nombre}?`);
    if(!confirmar) return;
    try {
      await eliminarEstudiante(estudiante.id);
      cargaEstudiantes();
    } catch (error) {
      console.error(error);
    }
  };

  return (
    <main className="contenedor">
      <h1>Lista de estudiantes</h1>
      <form onSubmit={handlerAgregar}>
        <input
          type="text"
          placeholder="Nombre del estudiante"
          value={nombre}
          onChange={(e) => setNombre(e.target.value)}
        />
        <input
          type="text"
          placeholder="Carrera del estudiante"
          value={carrera}
          onChange={(e) => setCarrera(e.target.value)}
        />
        <button type="submit">Agregar estudiante</button>
      </form>
      <h2>Estudiantes registrados</h2>
      <ul>
        {estudiantes.map((estudiante) => (
          <Estudiante
            key={estudiante.id}
            estudiante={estudiante}
            onEliminar={handlerEliminar}
          />
        ))}
      </ul>

      <p>Total de estudiantes: {estudiantes.length}</p>
    </main>
  );
}