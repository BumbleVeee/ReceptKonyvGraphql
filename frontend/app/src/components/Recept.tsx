import type { receptType } from "../types/receptType"

interface ReceptProps{
  recept:receptType
  kategoria?: string
}

export function Recept({recept, kategoria}:ReceptProps){
    return(
        <tr>
            <td>{recept.nev}</td>
            <td>{kategoria}</td>
            <td>{recept.leiras}</td>
            <td><img src={recept.kep_eleresi_ut} alt={recept.nev} /></td>
        </tr>
    )
}

export default Recept