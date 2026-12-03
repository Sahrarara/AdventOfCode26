with open("MostCommonId\Input.txt","r") as file:
    array = file.read().splitlines()
    noDupes = list(dict.fromkeys(array))

outputfile = open("MostCommonId\Output.txt","a")

for i in noDupes:
    counter = 0
    for j in array:
        if i == j :
            counter = counter + 1
    text = str(counter) + ":" + str(i) + "\n"
    outputfile.write(text)
outputfile.close()
