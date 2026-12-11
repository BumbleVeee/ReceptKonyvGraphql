import type { receptType } from "../types/receptType";

const API_URL='http://127.0.0.1:8000/api/recept'

export function getReceptek() {
  return fetch(API_URL)
    .then((response)=>{
        if(!response.ok){
            throw new Error("Failed to fetch receptek");
        }
        return response.json() as Promise<receptType[]>
    })
}

export function postRecept(ujRecept: Omit<receptType, "id">) {
  return fetch(API_URL, {
    method: "POST",
    headers:{
        "Content-Type":"applications/json",
        "Accept":"applocation/json"
    },
    body: JSON.stringify(ujRecept)
  })
    .then((response)=>{
        if(!response.ok){
            throw new Error("Failed to post recept");
        }
        return response.json() as Promise<receptType>
    })
}