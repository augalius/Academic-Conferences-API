# Academic Conferences API

**Student id**: w24059111

**Base URL**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/)

**Bearer token**: 

# Developer Endpoint

### GET request

**Authorisation**: Bearer token (required)

**Parameters**: none

**Description**: This endpoint only supports GET request and returns the studentID  and the name of a developer.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/developer](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/developer)

**Result**:

```json
{
    "student_id": "w24059111",
    "name": "Augustas Giedraitis"
}
```

# Author Endpoint

### GET request

**Authorisation**: Bearer token (required)

**Parameters**:

- author_id (optional)
- content_id (optional)
- search (optional)
- page (optional)

**Description**: This endpoint only supports GET requests. A basic GET request retrieves all authors from the database. If an optional “author_id” parameter is set, the API returns details about the specified author. If the “content_id” is used, the output will contain the authors of a specific content. When both parameters are used, the API returns a specified author from the provided content. Additionally, user can use the search parameter for filtering by title or description using the provided string. Moreover, this endpoint supports the page parameter which returns 10 results of the provided request.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/author?content_id=95693&search=an](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/author?content_id=95693&search=an)

**Result**:

```json
[
    {
        "author_id": 94363,
        "name": "Ashley Ge Zhang"
    },
    {
        "author_id": 95456,
        "name": "Yan  Chen"
    }
]
```

# Content Endpoint

### GET request

**Authorisation**: Bearer token (required)

**Parameters**:

- author_id (optional)
- content_id (optional)
- search (optional)
- page (optional)

**Description**: This endpoint only supports GET requests. A basic GET request retrieves all content from the database. If an optional “author_id” parameter is set, API returns the details about the specified author’s content. If the “content_id” is used, the output displays details about the specified content. When both parameters are used, the API returns the provided author’s specific content. Additionally, user can use the search parameter for filtering by title or description using the provided string. Moreover, this endpoint supports the page parameter which returns 10 results of the provided request.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/content?content_id=95695&page=1](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/content?content_id=95695&page=1)

**Result**:

```json
[
    {
        "content_id": 95695,
        "title": "Supporting Aim Assistance Algorithms through a Rapidly Trainable, Personalized Model of Players' Spatial and Temporal Aiming Ability",
        "abstract": "Multiplayer digital games can use aim assistance to help people with different levels of aiming ability to play together.  To dynamically provide each player with the right amount of assistance, an aim assistance algorithm needs a model of the player's ability that can be measured and updated during gameplay. The model must be based on difficulty parameters such as target speed, size, and duration, that can be adjusted in-game to change aiming difficulty, and must account for player's spatial and temporal aiming abilities.  To satisfy these requirements, we present the novel dynamic spatiotemporal model of a player's aiming ability, based on difficulty parameters that can be manipulated in a game. In a crowdsourced experiment with 72 participants, the model was found to accurately predict how close to a target a player can aim and to converge rapidly with a small set of observations of aiming tasks.",
        "doi_link": "https://doi.org/10.1145/3544548.3581293",
        "preview_video": null,
        "type": "Paper",
        "award": null
    }
]
```

# Award Endpoint

### GET request

**Authorisation**: Bearer token (required)

**Parameters**: none

**Description**: The request returns the details of all awards.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award)

**Result**:

```json
[
    {
        "award_id": 1,
        "name": "Best paper"
    },
    {
        "award_id": 2,
        "name": "Honourable mention"
    },
    {
        "award_id": 3,
        "name": "Best case study"
    },
    {
        "award_id": 4,
        "name": "Honourable case study"
    }
]
```

### POST request

**Authorisation**: Bearer token (required)

**Parameters**:

- name (required)

**Description**: The request creates a unique award by the provided “name” in the body. If an award with the same name already exists, an exception will be triggered.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award)

**Body (raw data)**:

```json
{
    "name": "Best content"
}
```

### PATCH request

**Authorisation**: Bearer token (required)

**Parameters**:

- award_id (required)
- name (required)

**Description**: The request updates the award, identified by “award_id” to the string written in “name”. If the award already exists, an exception will be triggered.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award)

**Body (raw data)**:

```json
{
    "award_id": 1,
    "name": "Worst paper"
}
```

### DELETE request

**Authorisation**: Bearer token (required)

**Parameters**:

- award_id (required)

**Description**: The request deletes the award identified by the provided “award_id”. If the specified id does not exist, the error message will be shown.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award?award_id=5](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/award?award_id=5)

# Manage Content Award Endpoint

### POST request

**Authorisation**: Bearer token (required)

**Parameters**:

- content_id (required)
- award_id (required)

**Description**: The request adds the provided award from the “award_id” to the certain content from “content_id” written in the body. If “content_id” or “award_id” are not in the database or if the content already has an award, appropriate error messages will be displayed.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/manage_content_award](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/manage_content_award)

**Body (raw data)**:

```json
{
    "content_id": 95695,
    "award_id": 2
}
```

### DELETE request

**Authorisation**: Bearer token (required)

**Parameters**:

- content_id (required)

**Description**: The request removes the award associated with the “content_id” from the database. If the “content_id” is not found or the content does not have an award, an exception will be triggered.

**Example**: [https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/manage_content_award?content_id=95695](https://w24059111.nuwebspace.co.uk/kv5035/coursework/part1/manage_content_award?content_id=95695)
