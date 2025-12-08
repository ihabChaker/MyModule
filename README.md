# MyModule

## Présentation

`MyModule` est un module PHP destiné à être utilisé avec une instance Omeka (ou une application compatible à base de modules). Il fournit une fonctionnalité de synchronisation/export des données d'Omeka vers un service LLM générique appelé "AnythingLLM" via un service interne `AnythingLLMService` et un job de synchronisation `SyncToAnythingLLM`.

Le module inclut :
- un service d'intégration `AnythingLLMService` et sa factory;
- un exportateur d'export de données `OmekaDataExporter` et sa factory;
- un job `Job/SyncToAnythingLLM.php` pour lancer l'envoi/synchronisation en arrière-plan;
- un contrôleur `SyncController.php` et une vue de synchronisation `view/my-module/sync/sync.phtml`.

## Fonctionnalités principales

- Exporter des entités Omeka (items, ressources, métadonnées) vers un format utilisable par un LLM.
- Envoyer ces données à un endpoint LLM via `AnythingLLMService`.
- Lancer une synchronisation planifiée ou manuelle via le job `SyncToAnythingLLM` ou le contrôleur.

## Pré-requis

- PHP 7.4+ (ou version requise par votre installation Omeka).
- Une instance Omeka (ou application compatible avec ce type de module).
- Un endpoint/API key pour le service LLM que vous comptez utiliser.




## Configuration

Le module lit sa configuration depuis `config/module.ini` et/ou `config/module.config.php`. Les paramètres essentiels à renseigner sont :

- `anything_llm.enabled` : activer/désactiver la synchronisation (true/false)
- `anything_llm.endpoint` : URL de l'API du LLM
- `anything_llm.api_key` : clé API (ou récupérer depuis une variable d'environnement pour plus de sécurité)
- `anything_llm.model` : nom du modèle à utiliser (optionnel selon le service)
- `anything_llm.timeout` : timeout des requêtes HTTP (en secondes)
 
Important : ces paramètres doivent être renseignés via le formulaire de configuration du module exposé par la méthode `getConfigForm()` (depuis l'interface d'administration du module). Utiliser `getConfigForm()` permet de saisir et sauvegarder les valeurs directement depuis l'interface d'administration d'Omeka, ce qui évite les modifications manuelles des fichiers de configuration et maintient la configuration synchronisée avec l'interface.



## Utilisation

- Lancer une synchronisation manuelle via l'interface si disponible (contrôleur `SyncController`).
- Planifier l'exécution du job `Job/SyncToAnythingLLM` via le système de tâches d'Omeka (ou un cron wrapper) pour des synchronisations régulières.

Exemple pour lancer le job depuis la ligne de commande (selon l'environnement) :

```bash
# commande illustrative — adaptez selon votre setup Omeka / CLI
php public/index.php job:run SyncToAnythingLLM
```




Readme généré avec GPT-5 mini avec la commande: Créer un readme file qui explique qu'est ce que fait il ce module et qu'est ce qu'il a besoin de faire comme configuration
