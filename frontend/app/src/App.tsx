import './App.css'
import Receptek from './components/Receptek'
import UjRecept from './components/UjRecept'

function App() {

  return (
    <>
      <header>Recept Könyv</header>
      <article>
        <UjRecept/>
        <Receptek/>
      </article>
      <footer>Készítette: Gubek Veronika</footer>
    </>
  )
}

export default App
