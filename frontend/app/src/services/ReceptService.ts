import type { receptType } from "../types/receptType";

const GRAPHQL_URL = "/graphql";

export async function getReceptek(): Promise<receptType[]> {
  const query = `
    query {
      receptek {
        id
        nev
        kat_id
        kep_eleresi_ut
        leiras
      }
    }
  `;

  const response = await fetch(GRAPHQL_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify({ query }),
  });

  if (!response.ok) {
    throw new Error("Failed to fetch receptek");
  }

  const json = await response.json();

  if (json.errors?.length) {
    throw new Error(json.errors[0].message);
  }

  return json.data.receptek;
}

export async function postRecept(ujRecept: receptType): Promise<receptType> {
  const query = `
    mutation ($nev: String!, $kat_id: Int!, $kep_eleresi_ut: String!, $leiras: String!) {
      createRecept(nev: $nev, kat_id: $kat_id, kep_eleresi_ut: $kep_eleresi_ut, leiras: $leiras) {
        id
        nev
        kat_id
        kep_eleresi_ut
        leiras
      }
    }
  `;

  const response = await fetch(GRAPHQL_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
    body: JSON.stringify({ query, variables: ujRecept }),
  });

  if (!response.ok) {
    throw new Error("Failed to post recept");
  }

  const json = await response.json();
  console.log("Mentés válasz:", json);

  if (json.errors?.length) {
    throw new Error(json.errors[0].message);
  }

  return json.data.createRecept;
}