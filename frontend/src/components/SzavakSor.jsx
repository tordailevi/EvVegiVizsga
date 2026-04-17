import { useContext } from "react";
import { SzavakContext } from "../context/SzavakContext";

function SzavakSor({ szavak }) {
  const { formData, setFormData } = useContext(SzavakContext);

  return (
    <tr>
      <td>{szavak.angol}</td>
      <td>{<input
                classname = "input"
                placeholder="Magyar jelentés"
                value={formData.nev}
                onChange={(e) =>
                setFormData({...formData, nev: e.target.value})
                }
            />}</td>
    </tr>
  );
}

export default SzavakSor;