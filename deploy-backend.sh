#!/bin/bash

# Configuration
USER="astranig"
HOST="91.204.209.25"
PORT="22" 
REMOTE_PATH="/home/astranig/astrani_backend/"

echo "🚀 Déploiement du Backend Laravel vers cPanel..."

rsync -avz --progress \
  --exclude='.env' \
  --exclude='vendor/' \
  --exclude='node_modules/' \
  --exclude='.git/' \
  --exclude='.vscode/' \
  --exclude='storage/logs/' \
  --exclude='storage/framework/cache/' \
  --exclude='storage/framework/sessions/' \
  --exclude='storage/framework/views/' \
  -e "ssh -p $PORT" \
  ./backend/ $USER@$HOST:$REMOTE_PATH

echo "✅ Déploiement terminé !"