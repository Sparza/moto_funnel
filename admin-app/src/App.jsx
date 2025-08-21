import { BrowserRouter, Routes, Route } from "react-router-dom";
import Login from "./Login";
import Leads from "./Leads";
import ProtectedRoute from "./ProtectedRoute";

function App() {

  // Usa una variable de entorno para determinar el basename
  //const basename =
  //process.env.NODE_ENV === "development" ? "/" : "/moto_funnel/admin-app";
  const basename = import.meta.env.VITE_BASENAME || "/";
  //console.log("basename "+basename); basename={basename}

  return (
    <BrowserRouter >
      <Routes>
        <Route path="/" element={<Login />} />
        <Route path="/login" element={<Login />} />
        <Route
          path="/admin"
          element={
            <ProtectedRoute>
              <Leads />
            </ProtectedRoute>
          }
        />
      </Routes>
    </BrowserRouter>
  );
}

export default App;
