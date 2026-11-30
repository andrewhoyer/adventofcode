import urllib.request
import json
from datetime import datetime, timezone

year            = 2025 # Event year
leaderboard_id  = 0000000 # Leaderboard ID. Likely a 7-digit number found in leaderboard URLs.
cookie          = "" # The Cookie session ID. 

url = "https://adventofcode.com/" + str(year) + "/leaderboard/private/view/" + str(leaderboard_id) + ".json"

req = urllib.request.Request(url)
req.add_header('Cookie', 'session=' + cookie)

try:
    
    response = urllib.request.urlopen(req, None, None)

    if response.status == 200:
        
        data = json.loads(response.read().decode('utf-8'))

        members = []

        for key in data['members'].keys():
            
            if data['members'][key]['local_score'] == 0:
                continue
            
            member = {'name': data['members'][key]['name'], 'score': data['members'][key]['local_score'], 'stars': data['members'][key]['stars']}
            
            time_string = ""
            for day in range(1, 13): # Use 26 for years 2024 and earlier

                dt = datetime(year, 12, day, 5, 0, 0, tzinfo=timezone.utc)
                
                if str(day) in data['members'][key]['completion_day_level']:
                    if "1" in data['members'][key]['completion_day_level'][str(day)]:
                        time_string += "," + str(round((data['members'][key]['completion_day_level'][str(day)]["1"]['get_star_ts'] - dt.timestamp()) / 60.0, 2))
                    else:
                        time_string += ",n/a"
                    if "2" in data['members'][key]['completion_day_level'][str(day)]:
                        time_string += "," + str(round((data['members'][key]['completion_day_level'][str(day)]["2"]['get_star_ts'] - dt.timestamp()) / 60.0, 2))
                    else:
                        time_string += ","
                else:
                    time_string += ",,"
            
            member['times'] = time_string

            if len(members) == 0:
                members.append(member)
            else:
                inserted = False
                for i in range(0, len(members)):
                    if member['score'] >= members[i]['score']:
                        members.insert(i, member)
                        inserted = True
                        break
                
                if inserted == False:
                    members.append(member)
        
        # Set up the header row
        output = "Name,Score,Stars"

        # Create
        for day in range(1, 13): # Use 26 for years 2024 and earlier
            output += ",D" + str(day) + "P1," + "D" + str(day) + "P2"
        
        output += "\n"

        for member in members:
                
            output += member['name'] + "," + str(member['score']) + "," + str(member['stars']) + member['times'] + "\n"

        print(f"{output}")
        
    else:
        # Handle an unsuccessful request code
        print(f"Request failed.")

except urllib.error.URLError as e:
    # This block handles network errors or server issues
    print(f"An error occurred: {e}")
