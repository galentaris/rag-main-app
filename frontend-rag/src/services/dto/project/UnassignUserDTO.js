export class UnassignUserDTO {
  constructor(userIds) {
    this.user_ids = userIds;
  }

  toApiPayload() {
    return {
      user_ids: this.user_ids
    };
  }
}
