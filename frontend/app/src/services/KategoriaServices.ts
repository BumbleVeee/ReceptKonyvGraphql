import type { kategoriaType } from "../types/kategoriaType";

const API_URL='http://127.0.0.1:8000/api/kategoria'

export function getKategoriak() {
  return fetch(API_URL)
    .then((response)=>{
        if(!response.ok){
            throw new Error("Failed to fetch kategoriak");
        }
        return response.json() as Promise<kategoriaType[]>
    })
}