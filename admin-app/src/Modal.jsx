import React from "react";

const Modal = ({ ids, isOpen, onClose, title, children }) => {
  if (!isOpen) return null; // No renderizar si no está abierto



  return (
    <>
    <div className={`modal-overlay ${isOpen ? "d-block" : ""}`} onClick={onClose}></div>

    <div className="modal show d-block" tabIndex="-1" role="dialog">
      <div className="modal-dialog" role="document">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">{title}</h5>
            <button
              type="button"
              className="btn-close"
              onClick={onClose}
            ></button>
          </div>
          <div className="modal-body">
            {/*<h5>Sesion {ids}</h5> */}
            {children}</div>
          <div className="modal-footer">
            <button
              type="button"
              className="btn btn-secondary"
              onClick={onClose}
            >
              Cerrar
            </button>
          </div>
        </div>
      </div>
    </div>
    </>
  );
};

export default Modal;
