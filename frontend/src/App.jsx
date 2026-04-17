/*import  from "./components/";
import  from "./components/";*/
import TemaSelect from "./components/TemaSelect";
import SzavakTablazat from "./components/SzavakTablazat";
import { SzavakProvider } from "./context/SzavakContext";
import './App.css'

function App() {
  return (
    <div className="container mt-4">
      <h1 className="mb-3">Szótár</h1>

      <SzavakProvider>
        <TemaSelect />
        <SzavakTablazat />
      </SzavakProvider>
    </div>
  );
}

export default App;
