#!/bin/bash
set -e

echo "==============================================="
echo " Déploiement Laravel (Filament) sur Cloud Run "
echo "==============================================="

PROJECT_ID="votre-projet-firebase-id"
REGION="europe-west1"
SERVICE_NAME="astrani-laravel-api"

echo "1. Construction et push de l'image Docker avec Cloud Build..."
gcloud builds submit --tag gcr.io/$PROJECT_ID/$SERVICE_NAME

echo "2. Déploiement sur Cloud Run..."
gcloud run deploy $SERVICE_NAME \
  --image gcr.io/$PROJECT_ID/$SERVICE_NAME \
  --platform managed \
  --region $REGION \
  --allow-unauthenticated \
  --set-env-vars="APP_ENV=production,APP_DEBUG=false,DB_CONNECTION=mysql,DB_HOST=127.0.0.1"

echo "3. Déploiement de la configuration Firebase Hosting..."
firebase deploy --only hosting

echo "Terminé !"
