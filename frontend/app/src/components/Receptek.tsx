import { useReceptContext } from "../contexts/ReceptContext"
import Recept from "./Recept"

export function Receptek() {
    const{receptekLista, kategoriakLista, load, error}= useReceptContext()

    if (load) {
        return(
            <p>Receptek betöltése...</p>
        )
    }
    if (error) {
        return(
            <p>
                {error}
            </p>
        )
    }
    return(
        <div>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    {
                        receptekLista.map((recept, i)=>{
                            const kategoria=kategoriakLista.find(k=>k.id===recept.kat_id)

                            return(
                                <Recept key={i} recept={recept} kategoria={kategoria?.nev}/>
                            )
                        })
                    }
                </tbody>
            </table>
        </div>
    )
}

export default Receptek