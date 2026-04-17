import { useContext } from "react";
import { SzavakContext } from "../context/SzavakContext";

function EgySzo() {

  return (
    <div className="card mt-4">
      <div className="card-body">
        <h2>{kivalasztott.nev}</h2>

        {kivalasztott.kep_eleresi_ut && (
          <img
            src={kivalasztott.kep_eleresi_ut}
            alt=""
            className="img-fluid mb-3"
            style={{ maxWidth: "300px" }}
          />
        )}

        <p>{kivalasztott.leiras}</p>
      </div>
    </div>
  );
}

export default EgyRecept;