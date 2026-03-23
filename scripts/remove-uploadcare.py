import json

with open('composer.json', 'r') as f:
    data = json.load(f)

data['require'] = {k: v for k, v in data['require'].items() if 'uploadcare' not in k.lower()}

with open('composer.json', 'w') as f:
    json.dump(data, f, indent=4)

print('uploadcare removed from composer.json')
