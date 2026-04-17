import { createContext, useState, useEffect } from "react";
import axios from "axios";

export const SzavakContext = createContext();

export const SzavakProvider = ({ children }) => {
    const [szavak, setSzavak] = useState([]);
    const [temak, setTemak] = useState([]);
    const [temaFilter, setTemaFilter] = useState("");
    const [formData, setFormData] = useState({
    nev: ""
  });


    useEffect(() => {
    axios.get("http://127.0.0.1:8000/api/szavak")
      .then(res => setSzavak(res.data))
      .catch(err => console.log(err));

    axios.get("http://127.0.0.1:8000/api/temak")
      .then(res => setTemak(res.data))
      .catch(err => console.log(err));
  }, []);


  return (
    <SzavakContext.Provider value={{
        szavak,
        temak,
        temaFilter,
        setTemaFilter,
        formData,
        setFormData
    }}>
      {children}
    </SzavakContext.Provider>
  );
}
