import { useContext } from "react";
import { SzavakContext } from "../context/SzavakContext";
import SzavakSor from "./SzavakSor";

function SzavakTablazat() {
  const { szavak, temaFilter } = useContext(SzavakContext);
  const { formData, setFormData } = useContext(SzavakContext);

  const szurtSzavak = szavak.filter(r =>
    temaFilter === "" || r.temaId == temaFilter
  );

  return (
    <table className="table table-striped">
      <thead>
        <tr>
          <th>Angol</th>
          <th>Magyar</th>
          <th>Visszajelzés</th>
        </tr>
      </thead>
      <tbody>
        <tr>
            {szurtSzavak.map(r => (
                <SzavakSor key={r.angol} szavak={r} />
            ))}
        </tr>
        
      </tbody>
    </table>
  );
}

export default SzavakTablazat;