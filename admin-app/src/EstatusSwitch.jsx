import React from "react";

const EstatusSwitch = ({ id, estatus, onToggle }) => {
  const handleChange = () => {
    onToggle(id); // Llamar a la función proporcionada con el ID del item
  };
  //estatus = Number(estatus);
  
  return (
    <>
      <input
        className="form-check-input"
        type="checkbox"
        role="switch"
        id={`atendido_${id}`}
        onChange={handleChange}
        checked={estatus === 1}
      />
      <label htmlFor={`atendido_${id}`}>¿Atendido?</label>
    </>
  );
};

export default EstatusSwitch;
