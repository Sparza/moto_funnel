// App.jsx
import React, { useEffect, useState } from "react";
import EstatusSwitch from "./EstatusSwitch";
import Modal from "./Modal";

const App = () => {
  const [datos, setDatos] = useState([]);
  const [error, setError] = useState(null);
  const [modalOpen, setModalOpen] = useState(false);
  const [modalData, setModalData] = useState([]);
  const [idSesion, setIdSesion] = useState(null);
  const apiUrl = import.meta.env.VITE_API_URL; // variable de entorno

  useEffect(() => {
    // Llamada a la API
    const fetchData = async () => {
      try {
        //console.log("Respuesta: ", apiUrl+"api_admin/index.php");
        const response = await fetch(
          apiUrl+"api_admin/index.php"
        );
        
        if (!response.ok) {
          throw new Error(`Error en la API: ${response.status}`);
        }
        const data = await response.json();
        setDatos(data);
      } catch (err) {
        setError(err.message);
      }
    };

    fetchData();
  }, []);

  if (error) {
    return <div>Error: {error}</div>;
  }

  const tableStyle = {
    color: "#686767", // Color del texto para toda la tabla
  };

  const centert = {
    textAlign: "center",
  };

  const centeredStyle = {
    width: "100%",
    display: "flex",
    justifyContent: "center",
    alignItems: "center",
  };

  const token = localStorage.getItem("token");
  //console.log("token: ", token);

  const handleEstatus = async (id) => {
    try {
      const requestBody = JSON.stringify({
        id: id,
        action: "update_status",
      });

      const response = await fetch(
        apiUrl+"api_admin/estatus.php",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: requestBody,
        }
      );

      // Verificar si la respuesta es exitosa
      if (!response.ok) {
        throw new Error(`Error en la solicitud: ${response.status}`);
      }

      // Actualizar el estado del item
      setDatos((prevDatos) =>
        prevDatos.map((item) =>
          item.id === id
            ? { ...item, estatus: item.estatus === 1 ? 0 : 1 }
            : item
        )
      );

      // Obtener el contenido de la respuesta
      const data = await response.json();
      //console.log("Respuesta Actualizar Estatus: ", data);

      // Aquí puedes actualizar el estado o realizar otras acciones
    } catch (error) {
      console.error("Error al llamar a la API:", error.message);
    }
  };

  const handleEliminar = async (id) => {
    try {
      const requestBody = JSON.stringify({ id });

      const response = await fetch(
        apiUrl+"api_admin/borrar.php",
        {
          method: "POST", // Método POST para enviar datos
          headers: {
            "Content-Type": "application/json", // Indicar que estamos enviando JSON
          },
          body: requestBody, // Pasar el cuerpo con el id
        }
      );

      if (!response.ok) {
        throw new Error(`Error en la solicitud: ${response.status}`);
      }

      // Actualizar el estado si el backend confirma la eliminación
      setDatos((prevDatos) => prevDatos.filter((item) => item.id !== id));
      console.log("Reg Eliminado");
    } catch (error) {
      console.error("Error al eliminar el registro:", error.message);
    }
  };

  const handleVer = async (id) => {
    setIdSesion(id);
    setModalOpen(true); // Abre la ventana modal

    try {
      const requestBody = JSON.stringify({ id });

      const response = await fetch(
        apiUrl+"api_admin/cotizaciones.php",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json", // Indicamos que el cuerpo es JSON
          },
          body: requestBody, // Enviar el id en el cuerpo de la solicitud
        }
      );

      if (!response.ok) {
        throw new Error(`Error en la solicitud: ${response.status}`);
      }

      const data = await response.json();
      console.log("Cotizaciones: ", data.cotizaciones);
      // Actualizar el estado con los detalles obtenidos
      setModalData(data.cotizaciones);
    } catch (error) {
      console.error("Error al cargar los detalles:", error);
    }
  };

  return (
    <div>
      <h1>Leads</h1>
      <> <a href="login">Login</a> </>
      {datos.length === 0 ? (
        <p>Cargando datos...</p>
      ) : (
        <table className="table-oswald table table-striped table-bordered">
          <thead>
            <tr>
              <th width="100">Nombre</th>
              <th width="90">Fecha</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            {datos.map((item, index) => (
              <tr id={`lead_${item.id}`} key={index}>
                <td>{item.nombre}</td>
                <td>{item.fecha}</td>
                <td>
                  <div
                    key={item.id}
                    className="form-check form-switch mb-3"
                    style={{ width: "100%" }}
                  >
                    <EstatusSwitch
                      id={item.id}
                      estatus={item.estatus}
                      onToggle={handleEstatus}
                    />
                  </div>

                  <a
                    href={`https://wa.me/${item.telefono}?text=Hola, veo que estás interesado en nuestros productos`}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="btn btn-sm btn-success me-2 mb-1"
                  >
                    <i className="bi bi-whatsapp" title="WhatsApp"></i>
                  </a>
                  <a
                    href={`#lead_${item.id}`}
                    className="btn btn-sm btn-primary me-2 mb-1"
                    onClick={() => handleVer(item.id_sesion)}
                  >
                    <i className="bi bi-eye" title="Ver"></i>
                  </a>
                  <a
                    href="#"
                    className="btn btn-sm btn-danger mb-1"
                    onClick={() => handleEliminar(item.id)}
                  >
                    <i className="bi bi-trash" title="Eliminar"></i>
                  </a>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
      
      <Modal
        ids={idSesion}
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        title="Cotizaciones"
      >
        {modalData ? (
          <>
            <ul>
              {modalData.map((item) => (
                <li key={`cotizacion_${item.id}`}>
                  <strong>
                    <b>{item.fecha_hora}</b>
                  </strong>
                  <br />
                  <strong>Modelo:</strong> {item.id_modelo}
                  <br />
                  <strong>Inicial:</strong> {item.inicial}
                  <br />
                  <strong>Cuotas:</strong> {item.cuotas}
                  <br />
                </li>
              ))}
            </ul>
          </>
        ) : (
          <>
            <br />
            <br />
            <p>Cargando...</p>
          </>
        )}
      </Modal>
      
    </div>
  );
};

export default App;
