#!/bin/bash

source /home/OpenAI/openai-env/bin/activate
ai_env_path=$(pwd)

python "$ai_env_path/ai-categorize.py" "$1" "$2"