package fr.univ_eiffel.jdict;

import javax.xml.stream.XMLInputFactory;
import javax.xml.stream.XMLStreamConstants;
import javax.xml.stream.XMLStreamReader;

public class DictionaryMaker {
    public static void main(String[] args) throws Exception {
        // 1. on crée le "doigt" qui va lire le XML arrivant sur l'entrée standard
        XMLStreamReader reader = XMLInputFactory.newInstance().createXMLStreamReader(System.in, "UTF-8");

        // 2. tant qu'il reste quelque chose à lire...
        while (reader.hasNext()) {
            int event = reader.next();     // ... le doigt avance d'un cran

            
            if (event == XMLStreamConstants.START_ELEMENT && "title".equals(reader.getLocalName())) {
                System.out.println(reader.getElementText()); //si cest une balise title on affiche le mot qu'elle contient
            }
        }
    }
}