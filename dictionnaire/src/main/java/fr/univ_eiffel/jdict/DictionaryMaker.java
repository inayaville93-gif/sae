package fr.univ_eiffel.jdict;

import javax.xml.stream.XMLInputFactory;
import javax.xml.stream.XMLStreamConstants;
import javax.xml.stream.XMLStreamReader;

public class DictionaryMaker {
    public static void main(String[] args) throws Exception {
        // 1. on crée le "doigt" qui va lire le XML arrivant sur l'entrée standard
        XMLStreamReader doigt = XMLInputFactory.newInstance().createXMLStreamReader(System.in, "UTF-8");

        // 2. tant qu'il reste quelque chose à lire...
        while (doigt.hasNext()) {
            int quoi = doigt.next();     // ... le doigt avance d'un cran

            // 3. si le doigt est sur une balise ouvrante, on affiche son nom
            if (quoi == XMLStreamConstants.START_ELEMENT) {
                System.out.println("balise : " + doigt.getLocalName());
            }
        }
    }
}